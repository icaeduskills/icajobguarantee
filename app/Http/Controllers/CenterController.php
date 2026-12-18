<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Center;
use App\Models\State;
use App\Models\City;
use App\Models\Course;
use App\Models\Gallery;
use App\Models\CourseType;
use App\Models\CenterCourse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CenterController extends Controller
{
    public function state($slug)
    {
        try {
            $contentMain = State::where('slug', $slug)->first();
            $centers = Center::where('state_id', $contentMain->id);
            $centers->where('status', 1);
            if (isset($_COOKIE['lng']) && isset($_COOKIE['lat'])) {
                $centers->orderBy(DB::raw('POW((lng-' . "22.707401" . '),2) + POW((lat-' . "88.387015" . '),2)'));
            }
            $centers = $centers->get();
            //select * from `centers` where `state_id` = 35 and `status` = '1'
            $states = State::where('status', 1)->get();
            $cities = City::where('state_id', $contentMain->id)->where('status', 1)->orderBy("name", "asc")->get();
            $centerGridBox = false;
            if ($contentMain->slug == "delhi") {
                $centerGridBox = true;
            }
            return view('centers.index', compact('centers', 'states', 'contentMain', 'cities', 'centerGridBox'));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }

    public function city($slug)
    {
        try {

            $contentMain = City::where('slug', $slug)->first();
            $state = State::where('id', $contentMain->state_id)->first();
            $centers = Center::where('city_id', $contentMain->id)->where('status', 1)->get();
            $states = State::where('status', 1)->get();
            $cities = City::where('state_id', $contentMain->state_id)->where('status', 1)->orderBy("name", "asc")->get();
            return view('centers.city', compact('centers', 'states', 'state', 'contentMain', 'cities'));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }

    }

    public function viewCenters($slug)
    {
        try {
            $contentMain = Center::where('slug', $slug)->first();
            if($contentMain === null || $contentMain->status == -1){
                abort(404);
            }
            $contentMain->model = 'Center';
            $template = ($contentMain->template)?'centers.view-'.$contentMain->template: "view-old";
            if ($contentMain === null) {
                return redirect('/centers', 301);
            }

            // if ($contentMain->status == "0") {
            //     $template = 'centers.comingsoon';
            // }

            $centerCourses = CenterCourse::where('center_id', $contentMain->id)->where('status', 1)->get();

            $courseType = DB::table('course_type')
                ->join('courses', 'course_type.id', '=', 'courses.type_id')
                ->select('course_type.id as category_id', 'course_type.name as category', 'course_type.slug as slug')
                ->whereIn('courses.id', json_decode($contentMain->courses))
                ->distinct()
                ->orderBy('course_type.id', 'asc')
                ->get();

            $courses_of_center = DB::table('courses')
                ->join('course_type', 'course_type.id', '=', 'courses.type_id')
                ->select('courses.*', 'course_type.slug as categorySlug')
                ->whereIn('courses.id', json_decode($contentMain->courses))
                ->where('courses.status', 1)
                ->get();

            $courses = DB::table('courses')
                ->join('course_type', 'course_type.id', '=', 'courses.type_id')
                ->select('courses.*', 'course_type.slug as categorySlug')
                ->whereIn('courses.id', json_decode($contentMain->courses))
                ->where('courses.status', 1)
                ->get();

            $directoryPath = public_path('gallery/'.$contentMain->slug);
            $gallery = [];
            if (File::isDirectory($directoryPath)) {
                $folders = File::directories($directoryPath);
                foreach($folders as $folder) {
                    $basename = basename($folder);
                    $folderName = ucwords(implode(" ", explode('-',$basename)));
                    $files = File::files($folder);
                    $fileNames = [];
                    foreach($files as $file) {
                        $fileNames[] = $contentMain->slug.'/'.$basename.'/'.pathinfo($file, PATHINFO_FILENAME).'.'.pathinfo($file, PATHINFO_EXTENSION);
                    }
                    $gallery[$basename]['name'] = $folderName;
                    $gallery[$basename]['images'] = $fileNames;
                }
            }

            $states = State::where('status', 1)->get();
            $center = $contentMain->name;
            $state = State::select('name', 'region')->where('id', $contentMain->state_id)->first();
            return view($template, compact('contentMain', 'center', 'courses', 'courses_of_center', 'courseType', 'gallery', 'states', 'centerCourses', 'state'));
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e);
        }

    }

    // public function getCitiesByStateId(Request $request){
    //     try {
    //         $data = $request->all();
    //         $cities = City::where('state_id', $data['state_id'])->orderBy('name', 'asc')->get();
    //         return response()->json($cities,$this->_statusOK);
    //     } catch(\Illuminate\Database\QueryException $e){

    //     }
    // }

    public function getCenterForWhatsapp($city, Request $request)
    {
        try {
            $data = $request->all();

            $page = isset($data['page']) ? $data['page'] : 1;
            $centerCount = DB::table('centers')
                ->join('cities', 'cities.id', '=', 'centers.city_id')->
                where('cities.name', 'Like', "%$city%")->where('centers.status', 1)->count();

            $centers = DB::table('centers')
                ->join('cities', 'cities.id', '=', 'centers.city_id')
                ->select('centers.id as center_id', 'centers.name as center')
                ->where('cities.name', 'Like', "%$city%")->where('centers.status', 1)->paginate(9, ['*'], 'page', $page);

            return response()->json($centers, 200);
        } catch (\Illuminate\Database\QueryException $e) {

        }
    }
}
