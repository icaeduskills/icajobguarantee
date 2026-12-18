<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Curriculum;
use App\Models\Center;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    //
    public function index($slug, Request $request)
    {
        $contentMain = Location::where('slug', $slug)->firstOrFail();
        $contentMain->model = "Location";
        $cityCenters = Center::where('city_id', $contentMain->city_id)->get();
        $carriculams = Curriculum::where('course_id', $contentMain->course_id)->get();
        $testimonials = Testimonial::where('course_id', $contentMain->course_id)->get();
        return view("location." . $contentMain->template, compact('contentMain', 'cityCenters', 'carriculams', 'testimonials'));
    }
}
