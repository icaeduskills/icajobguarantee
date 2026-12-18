<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseType;
use App\Models\Curriculum;
use App\Models\Review;
use App\Models\Tag;
use App\Models\Testimonial;
use App\Models\Blog;

class CourseController extends Controller
{
    public function __construct()
    {
    }

    public function courseListByCategory($slug)
    {
        try {
            $contentMain = CourseType::where('slug', $slug)->first();

            $courses = DB::table('courses')
                ->join('course_type', 'course_type.id', '=', 'courses.type_id')
                ->select('courses.*', 'courses.name as course_name', 'course_type.name as category', 'course_type.id as category_id')
                ->where('course_type.slug', $slug)
                ->where('courses.status', 1)
                ->distinct()
                ->orderBy('courses.id', 'asc')
                ->get();


            $course_id = $contentMain->id;
            $courseTypes = CourseType::where('status', 1)->get();
            $model = "CourseType";
            return view('courses.index', compact('model', 'courses', 'course_id', 'courseTypes', 'contentMain'));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function courseListByTag($slug)
    {
        try {
            $contentMain = Tag::where('slug', $slug)->first();
            $courses = DB::table('courses')
                ->join('course_type', 'course_type.id', '=', 'courses.type_id')
                ->select('courses.*', 'courses.name as course_name', 'course_type.name as category', 'course_type.id as category_id')->where('tags', 'like', '%"' . $contentMain->id . '"%')->orderBy('name', 'asc')->get();
            $course_id = $contentMain->id;
            $courseTypes = CourseType::where('status', 1)->get();
            $model = "CourseType";
            return view('tags.index', compact('model', 'courses', 'course_id', 'courseTypes', 'contentMain'));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }


    public function viewCourse($slug)
    {
        try {

            $contentMain = Course::where('slug', $slug)->where('status', "1")->first();
            if (!$contentMain) {
                abort(404);
            }
            $contentMain->course_id = $contentMain->id;
            $contentMain->model = 'Course';

            if ($contentMain->tags) {
                $contentMain->tags = Tag::select('name', 'slug')->whereIn("id", json_decode($contentMain->tags))->get();
            }
            $course_id = $contentMain->type_id;
            $carriculams = Curriculum::where('course_id', $contentMain->id)->get();

            //Related Courses
            $courses = DB::table('courses')
                ->join('course_type', 'course_type.id', '=', 'courses.type_id')
                ->select('courses.*', 'courses.name as course_name', 'course_type.name as category', 'course_type.id as category_id')
                ->where('courses.id', '!=', $contentMain->id)
                ->where('type_id', $contentMain->type_id)->get();

            $model = "Course";
            $utm_campaign = $contentMain->utm_campaign;
            $utm_source = $contentMain->utm_source;

            // Testimonials
            $testimonials = Testimonial::where('course_id', $contentMain->id)->where('status', "1")->orderBy('id', 'desc')->limit(8)->get();

            // Course Blogs
            $assignedCatIds = !empty($contentMain->blog) ? (is_array(json_decode($contentMain->blog, true)) ? json_decode($contentMain->blog, true) : [$contentMain->blog]) : [];
            $courseBlogs = collect();

            if (!empty($assignedCatIds)) {
                $query = Blog::query();
                $query->where(function($q) use ($assignedCatIds) {
                    foreach ($assignedCatIds as $catId) {
                        $q->orWhere('categories', 'like', '%"' . $catId . '"%')
                          ->orWhere('categories', 'like', '%,' . $catId . ',%')
                          ->orWhere('categories', 'like', '[' . $catId . '%')
                          ->orWhere('categories', 'like', '%' . $catId . ']');
                    }
                });
                $courseBlogs = $query->latest()->take(6)->get();
            }

            if ($courseBlogs->isEmpty()) {
                $courseBlogs = Blog::latest()->take(6)->get();
            }
            if ($courseBlogs->isEmpty() && function_exists('getBlogs')) {
                $courseBlogs = getBlogs(null, 6);
            }

            $template = 'old';
            if($contentMain->course_template){
                $template = $contentMain->course_template;
            }
            $view = ($contentMain->type_id == '1') ? "jg-view" : $template;
            return view('courses.'.$view, compact('model', 'contentMain', 'course_id', 'carriculams', 'courses', 'testimonials', 'courseBlogs'));
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, "200");
        }
    }
}
