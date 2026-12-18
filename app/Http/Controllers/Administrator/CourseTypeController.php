<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseType;
use App\Models\Brochure;

class CourseTypeController extends Controller
{
    //Course Type
    public function index()
    {
        try {

            $courseType = CourseType::all();

            $brochures = Brochure::all();
            return view('administrator.coursetype.index', compact('courseType', 'brochures'));

        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }

    }

    public function show($uuid)
    {
        try {
            $courseType = CourseType::where('uuid', $uuid)->first();
            $listCourseType = CourseType::all();
            $brochures = Brochure::all();

            return view('administrator.coursetype.show', compact('courseType', 'listCourseType', 'brochures'));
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
                'description' => 'required',
                'status' => 'required',
                'utm_campaign' => 'required',
                'utm_source' => 'required',
            ]);
            if (!CourseType::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Record added failed!']);
            }
            return redirect()->back()->with('message', 'Record added successfully!');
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
                'description' => 'required',
                'status' => 'required',
                'utm_campaign' => 'required',
                'utm_source' => 'required',
            ]);
            if ($data['course_type_id'] <= 0) {
                CourseType::create($data);
            } else {
                $courseType = CourseType::findOrFail($data['course_type_id']);
                $courseType->update($data);
            }
            return redirect()->back()->with('message', 'Page updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }

    public function save(Request $request)
    {
        try {
            $data = $request->all();

            $validatedData = $request->validate([
                'title' => 'required',
                'slug' => 'required',
                'description' => 'required',
                'status' => 'required',
                'utm_campaign' => 'required',
                'utm_source' => 'required',
            ]);
            if ($data['course_type_id'] <= 0) {
                CourseType::create($data);
            } else {
                $courseType = CourseType::findOrFail($data['course_type_id']);
                $courseType->update($data);
            }
            return redirect()->back()->with('message', 'Page updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e->getMessage());
        }
    }


    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:course_type,uuid',
            ]);

            $courseType = CourseType::where('uuid', $request->uuid)->first();
            if (!$courseType->delete()) {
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
            $trashedCourseTypes = CourseType::onlyTrashed()->get();
            return view('administrator.coursetype.trash', compact('trashedCourseTypes'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:course_type,uuid',
        ]);
        $courseType = CourseType::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if (!$courseType->restore()) {
            return redirect()->back()->with('error', 'Failed to restore record');
        }
        return redirect()->back()->with('message', 'Ad Page restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $courseTypes = CourseType::onlyTrashed()->get();
            foreach ($courseTypes as $courseType) {
                $courseType->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
