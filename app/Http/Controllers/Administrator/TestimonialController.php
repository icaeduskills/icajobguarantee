<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Models\Course;
use App\Models\Center;
use App\Models\Recruiter;
class TestimonialController extends Controller
{
    //
    public function index()
    {
        try {
            $testimonials = Testimonial::all();
            return view('administrator.testimonials.index', compact('testimonials'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function add()
    {
        try {
            $courses = Course::all();
            $centers = Center::all();
            $recruiters = Recruiter::all();
            return view('administrator.testimonials.add', compact('courses', 'recruiters', 'centers'));
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function show($uuid)
    {
        try {
            $testimonial = Testimonial::where('uuid', $uuid)->first();
            $courses = Course::all();
            $centers = Center::all();
            $recruiters = Recruiter::all();
            return view('administrator.testimonials.show', compact('testimonial', 'courses', 'recruiters', 'centers'));
        } catch (\Illuminate\Database\QueryException $e) {
        }
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'comment' => 'required',
                'course_id' => 'required',
            ]);
            if (!Testimonial::create($data)) {
                return redirect()->back()->withErrors(['error' => 'Failed to create record!']);
            }
            return redirect()->back()->with('message', 'Record created successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'comment' => 'required',
                'course_id' => 'required',
                'uuid' => 'required|exists:testimonials,uuid',
            ]);
            $testimonial = Testimonial::where('uuid', $data['uuid'])->first();
            if (!$testimonial->update($data)) {
                return redirect()->back()->with('error', 'Failed to update record!');
            }
            return redirect()->back()->with('message', 'Record updated successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:testimonials,uuid',
        ]);
        $testimonial = Testimonial::where('uuid', $request->input('uuid'))->first();
        if (!$testimonial->delete()) {
            return redirect()->back()->with('error', 'Failed to delete record!');
        }
        return redirect()->back()->with('message', 'Record deleted successfully!');
    }

    public function trash()
    {
        try {
            $testimonials = Testimonial::onlyTrashed()->get();
            return view('administrator.testimonials.trash', compact('testimonials'));
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function restore(Request $request)
    {
        $request->validate([
            'uuid' => 'required|exists:testimonials,uuid',
        ]);
        $testimonial = Testimonial::withTrashed()->where('uuid', $request->input('uuid'))->first();
        if ($testimonial) {
            $testimonial->restore();
        }
        return redirect()->back()->with('message', 'Record restored successfully!');
    }

    public function restoreAll()
    {
        try {
            $testimonials = Testimonial::onlyTrashed()->get();
            foreach ($testimonials as $testimonial) {
                $testimonial->restore();
            }
            return redirect()->back()->with('message', 'All records restored successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
