<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseType;
use App\Models\Curriculum;
use App\Models\Tag;
use App\Models\Brochure;
use Illuminate\Support\Facades\DB;

use App\Models\Category;

class CourseController extends Controller
{
    //
    public function index()
    {
        try {
            $allcourses = Course::all();
            return view('administrator.courses.index', compact('allcourses'));

        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }

    }

    public function add()
    {
        $courseType = CourseType::all();
        $brochures = Brochure::all();
        $blogCategories = Category::all();
        return view('administrator.courses.add', compact('courseType', 'brochures', 'blogCategories'));
    }

    public function show($uuid)
    {
        try {
            $course = Course::where('uuid', $uuid)->firstOrFail();
            if ($course->tags != '') {
                $course->tags = Tag::select('id', 'name')->whereIn("id", json_decode($course->tags))->get();
            }
            $brochures = Brochure::all();
            $courseType = CourseType::all();
            $blogCategories = Category::all();

            $faq = DB::table('faq_meta')->select('faqs')->where('model', 'Course')->where('model_id', $course->id)->first();
            if ($faq !== null) {
                $faq = json_decode($faq->faqs, true);
            } else {
                $faq = [];
            }
            return view('administrator.courses.show', compact('course', 'courseType', 'brochures', 'blogCategories', 'faq'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function curriculum($id)
    {
        try {
            $carriculam = Curriculum::where('course_id', $id)->get();
            $course = Course::find($id);
            return view('administrator.courses.curriculum', compact('carriculam', 'id', 'course'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'no_of_module' => 'required',
            ]);

            if (isset($data['tags'])) {
                $data['tags'] = json_encode($data['tags']);
            }

            if (isset($data['blog']) && !empty($data['blog'])) {
                $data['blog'] = json_encode($data['blog']);
            } else {
                $data['blog'] = null;
            }

            $course = Course::create($data);
            if (!$course) {
                return redirect()->back()->withErrors(['error' => 'Failed to create record!']);
            }

            $carriculam = array_fill(0, $data['no_of_module'], array('course_id' => $course->id));
            foreach ($carriculam as $key => $value) {
                Curriculum::create($value);
            }

            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Course')->where('model_id', $course->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Course', 'model_id' => $course->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }
            }
            return redirect()->back()->with('message', 'Course updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'no_of_module' => 'required',
                'uuid' => 'required|uuid|exists:courses,uuid',
            ], [
                'uuid' => 'Invalid Course identifier'
            ]);

            if (isset($data['tags'])) {
                $data['tags'] = json_encode($data['tags']);
            }

            if (isset($data['blog']) && !empty($data['blog'])) {
                $data['blog'] = json_encode($data['blog']);
            } else {
                $data['blog'] = null;
            }

            $course = Course::where('uuid', $data['uuid'])->firstOrFail();
            if (!$course->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to update record!']);
            }
            $carriculam = Curriculum::where('course_id', $course->id)->get();
            if ($carriculam->count() < $data['no_of_module']) {
                $carriculam = array_fill(0, $data['no_of_module'] - $carriculam->count(), array('course_id' => $course->id));
                foreach ($carriculam as $key => $value) {
                    Curriculum::create($value);
                }
            }

            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Course')->where('model_id', $course->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Course', 'model_id' => $course->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }
            }

            return redirect()->back()->with('message', 'Course updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function save(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'slug' => 'required',
                'no_of_module' => 'required',
                'uuid' => 'required|uuid|exists:courses,uuid',
            ], [
                'uuid' => 'Invalid Course identifier'
            ]);

            if (isset($data['tags'])) {
                $data['tags'] = json_encode($data['tags']);
            }

            if (isset($data['blog']) && $data['blog'] != '') {
                $data['blog'] = json_encode($data['blog']);
            }

            if ($data['uuid'] <= 0) {
                $course = Course::create($data);
                if ($course->id) {
                    $carriculam = array_fill(0, $data['no_of_module'], array('course_id' => $course->id));
                    foreach ($carriculam as $key => $value) {
                        Curriculum::create($value);
                    }
                }
            } else {
                $course = Course::where('uuid', $data['uuid'])->firstOrFail();
                $carriculam = Curriculum::where('course_id', $course->id)->get();
                if ($carriculam->count() < $data['no_of_module']) {
                    $carriculam = array_fill(0, $data['no_of_module'] - $carriculam->count(), array('course_id' => $course->id));
                    foreach ($carriculam as $key => $value) {
                        Curriculum::create($value);
                    }
                }
                $course->update($data);
            }

            // Update Faq Meta
            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'Course')->where('model_id', $course->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'Course', 'model_id' => $course->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }
            }

            return redirect()->back()->with('message', 'Course updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function saveCurriculum(Request $request)
    {
        try {
            $data = $request->all();
            foreach ($data['curriculum'] as $key => $value) {
                $value['lecture'] = (isset($value['lecture'])) ? json_encode($value['lecture']) : '';
                $carriculam = Curriculum::findOrFail($key);
                $carriculam->update($value);
            }
            return redirect()->back()->with('message', 'Page updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function trash()
    {
        try {
            $trashedCourses = Course::onlyTrashed()->get();
            return view('administrator.courses.trash', compact('trashedCourses'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:courses,uuid',
        ]);
        $course = Course::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($course) {
            $course->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedCourses = Course::onlyTrashed()->get();
            foreach ($trashedCourses as $course) {
                $course->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}
