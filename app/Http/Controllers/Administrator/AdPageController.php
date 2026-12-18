<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Adspage;
use App\Models\CourseType;
use App\Models\Center;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use App\Traits\CreatesTemplateBladeFile;

class AdPageController extends Controller
{
    use CreatesTemplateBladeFile;

    public function index()
    {
        try {
            $adPages = Adspage::all();
            return view('administrator.adPages.index', compact('adPages'));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function add()
    {
        try {
            $courseCategories = CourseType::all();
            $courses = Course::all();
            $centers = Center::all();
            return view('administrator.adPages.add', compact('courseCategories', 'centers', 'courses'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function show($uuid)
    {
        try {
            $courseCategories = CourseType::all();
            $courses = Course::all();
            $centers = Center::all();
            $adPage = Adspage::where('uuid', $uuid)->first();
            return view('administrator.adPages.show', compact('adPage', 'courseCategories', 'centers', 'courses'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();

            $request->validate([
                'title' => 'required',
                'slug' => 'required',
            ]);

            if (isset($data['course_type_id']) && $data['course_type_id'] != '') {
                $data['course_type_id'] = json_encode($data['course_type_id']);
            }

            $adPage = Adspage::create($data);
            if (!$adPage) {
                return redirect()->back()->withErrors(['error' => 'Failed to create record!']);
            }
            if (!$this->createTemplateBladeFile($data['template'] ?? null, 'views/adPage')) {
                return redirect()->back()->with('message', 'Record created, but failed to create template file!');
            }

            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'AdPage')->where('model_id', $adPage->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'AdPage', 'model_id' => $adPage->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }

            }

            return redirect()->back()->with('message', 'Ad Page updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();

            $validatedData = $request->validate([
                'title' => 'required',
                'slug' => 'required',
            ]);

            if (isset($data['course_type_id']) && $data['course_type_id'] != '') {
                $data['course_type_id'] = json_encode($data['course_type_id']);
            }

            $adPage = Adspage::where('uuid', $data['uuid'])->first();
            if (!$adPage->update($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to update record']);
            }

            if (isset($data['faq']) && $data['faq'] != '') {
                $data['faq'] = json_encode($data['faq']);
                $faq = DB::table('faq_meta')->select('id')->where('model', 'AdPage')->where('model_id', $adPage->id)->first();
                if ($faq === null) {
                    DB::table('faq_meta')->insert(['model' => 'AdPage', 'model_id' => $adPage->id, 'faqs' => $data['faq']]);
                } else {
                    DB::table('faq_meta')->where('id', $faq->id)->update(['faqs' => $data['faq']]);
                }

            }

            return redirect()->back()->with('message', 'Ad Page updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:adpages,uuid',
            ]);

            $adPage = Adspage::where('uuid', $request->uuid)->first();
            if (!$adPage->delete()) {
                return redirect()->back()->with('message', 'Failed to delete record');
            }
            return redirect()->back()->with('message', 'Record deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function trash()
    {
        try {
            $adPages = Adspage::onlyTrashed()->get();
            return view('administrator.adPages.trash', compact('adPages'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:adpages,uuid',
        ]);
        $adPage = Adspage::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$adPage->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Ad Page restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $trashedAdPages = Adspage::onlyTrashed()->get();
            foreach ($trashedAdPages as $adPage) {
                $adPage->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
