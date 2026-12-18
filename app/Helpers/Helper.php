<?php

use Illuminate\Support\Facades\DB;
use Jenssegers\Agent\Facades\Agent;
use Illuminate\Support\Facades\Cache;
use Razorpay\Api\Api;
use App\Models\Center;
use App\Models\Course;
use App\Models\CourseType;
use App\Models\State;
use App\Models\City;
use App\Models\Vacancy;
use App\Models\JobType;
use App\Models\Media;
use App\Models\Setting;
use App\Models\Review;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Author;
use App\Models\Tag;
use App\Models\Category;
use App\Models\Curriculum;
use App\Models\Assessment;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Report;
use App\Models\Recruiter;
use App\Models\Post;

if (!function_exists('check_device')) {
    function check_device($param = null)
    {
        $device = "";
        switch ($param) {
            case 'desktop':
                $device = Agent::isDesktop();
                break;
            case 'tablet':
                $device = Agent::isTablet();
            case 'mobile':
                $device = Agent::isPhone();
                break;
            case 'os':
                $device = Agent::device();
                break;
        }

        return $device;
    }
}

if (!function_exists('getSizedImage')) {
    function getSizedImage($size, $id = null)
    {
        $size = ($size) ? $size . '_' : "";
        $media = DB::table('media')->where('id', $id)->first();
        if ($media) {
            $filename = env('APP_URL') . $media->path . '/' . $size . $media->filename;
            return $filename;
            //return $filename = env('APP_URL').$media->path.'/'.$size.$media->filename;
        } else {
            return false;
        }
    }
}

if (!function_exists('getAttachmentUrl')) {
    function getAttachmentUrl($id)
    {
        $media = DB::table('media')->where('id', $id)->first();
        if ($media) {
            return $filename = env('APP_URL') . $media->path . '/' . $media->filename;
        } else {
            return false;
        }
    }
}

if (!function_exists('thousandsCurrencyFormat')) {
    function thousandsCurrencyFormat($num)
    {
        if ($num > 1000) {
            $x = round($num);
            $x_number_format = number_format($x);
            $x_array = explode(',', $x_number_format);
            $x_parts = array('k', 'm', 'b', 't');
            $x_count_parts = count($x_array) - 1;
            $x_display = $x;
            $x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
            $x_display .= $x_parts[$x_count_parts - 1];
            return $x_display;
        }
        return $num;
    }
}

if (!function_exists('get_theme_setting')) {
    function get_theme_setting($value)
    {
        $media = Setting::where('key', $value)->first();
        return (isset($media->value)) ? $media->value : "null";
    }
}

if (!function_exists('get_reviews_ratings')) {
    function get_reviews_ratings($model = "", $model_id = "")
    {
        $reviews = DB::table('reviews');
        if ($model) {
            $reviews->where('model', $model);
        }
        if ($model_id) {
            $reviews->where('model_id', $model_id);
        }
        $reviews->where('status', "1");
        $reviews = $reviews->paginate(10);
        ;

        $total = $reviews->sum('rating');

        if (count($reviews) <= 0) {
            return false;
        }

        $avg = number_format((float) $total / count($reviews), 1, '.', '');

        $ratingvalue = array();
        foreach ($reviews as $key => $review) {
            $ratingvalue[] = $review->rating;
        }
        $ratingvalue = array_count_values($ratingvalue);

        $ratings = array();
        for ($i = 5; $i >= 1; $i--) {
            $ratings[$i] = (array_key_exists($i, $ratingvalue)) ? $ratingvalue[$i] : "0";
        }
        $reviewRatings = array(
            'reviews' => $reviews,
            'avarageRating' => $avg,
            'reviewCount' => count($reviews),
            'ratings' => $ratings
        );
        return $reviewRatings;
    }
}

if (!function_exists('send_mobile_otp')) {
    function send_mobile_otp($mobile)
    {
        try {
            $otpvalue = rand(1111, 9999);
            $lastdigit = substr($mobile, -4);
            $url = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=false&from=ICAEDU&to=" . $mobile . "&text=" . $otpvalue . "+is+your+One+Time+Password+%28OTP%29+for+course+enquiry+at+ICA+Edu+Skills+Pvt+Ltd.+for+the+mobile+number+xxxxxx" . $lastdigit . ".+Thank+you+for+your+inquiry.%0D%0A&dltContentId=1207173138503092263&dltPrincipalEntityId=1201159245568554682";

            $curl_result = curl_function($url);
            if ($curl_result['statusCode'] != "200") {
                return false;
            }
            return [
                "lastdigit" => $lastdigit,
                "otp_value" => $otpvalue,
                "status" => "1"
            ];
        } catch (\Illuminate\Database\QueryException $e) {
            return json_encode($e->getMessage());
        }
    }
}

if (!function_exists('getAllTestimonials')) {
    function getAllTestimonials()
    {
        $testimonials = DB::table('testimonials')->where('status', "1")->get();
        return $testimonials;
    }
}

if (!function_exists('getTestimonials')) {
    function getTestimonials($center_id = null, $course_id = null, $limit = null)
    {
        $testimonials = Testimonial::select();
        if($center_id != null){
            $testimonials = $testimonials->where('center_id', $center_id);
        }
        if($course_id != null){
            $testimonials = $testimonials->where('course_id', $course_id);
        }
        if($limit != null){
            $testimonials = $testimonials->limit($limit);
        }
        return $testimonials->get();
    }
}

if (!function_exists('getFaqs')) {
    function getFaqs($model = null, $model_id = null, $is_category = 0, $limit = 10)
    {
        $faq_ids = DB::table('faq_meta')->select('faqs')->where('model', $model)->where('model_id', $model_id)->where('is_category', $is_category)->first();
        $faq = DB::table('faqs');
        if ($faq_ids !== null) {
            $faq->whereIn('id', json_decode($faq_ids->faqs));
        }
        $faq = $faq->where('status', "1")->paginate($limit);

        return $faq;
    }
}

if (!function_exists('getAllFaqs')) {
    function getAllFaqs()
    {
        $faq = DB::table('faqs')->where('status', "1")->get();
        return $faq;
    }
}

if (!function_exists('getAllFaqCategories')) {
    function getAllFaqCategories()
    {
        $categories = DB::table('faq_categories')->where('status', "1")->orderBy('name', 'asc')->get();
        return $categories;
    }
}

if (!function_exists('getAllFaqCategoryById')) {
    function getAllFaqCategoryById($id)
    {
        if (!$id) {
            return null;
        }
        return FaqCategory::find($id);
    }
}

if (!function_exists('getFaqsModule')) {
    function getFaqsModule($model = null, $model_id = null, $limit = 10)
    {
        $faq_ids = DB::table('faq_meta')->select('faqs')->where('model', $model)->where('model_id', $model_id)->first();
        if (!$faq_ids) {
            return false;
        }

        $faqs = [];
        foreach (json_decode($faq_ids->faqs) as $key => $value) {
            $categoryName = DB::table('faq_categories')->select('name', 'id')->where('id', $value)->first();
            if ($categoryName) {
                $faqs[$key]['name'] = $categoryName->name;
                $faqs[$key]['value'] = DB::table('faqs')->where('category_id', 'like', '%"' . $value . '"%')->where('status', "1")->get();
            }
        }
        return $faqs;
    }
}

if (!function_exists('getAllBlogs')) {
    function getAllBlogs()
    {
        // Get Post
        $url = "https://www.icajobguarantee.com/blog/wp-json/wp/v2/posts?filter[orderby]=date&order=desc&per_page=100&_fields=id,title,date";
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);

        $post = json_decode($resp);
        return $post;
    }
}

if (!function_exists('getRecruiters')) {
    function getRecruiters($center_id = null)
    {
        $recruiters = Recruiter::select("*");
        if($center_id != null){
            $recruiters->where('center_id', 'LIKE', '%"'.$center_id.'"%');
        }
        return $recruiters->where('status', "1")->get();
    }
}

if (!function_exists('getAssessment')) {
    function getAssessment()
    {
        try {
            $assessment = Assessment::all();
            return $assessment;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getJoinees')) {
    function getJoinees($center_id = null, $course_id = null, $count = 12)
    {
        $placements = DB::table('placements');
        if ($center_id) {
            $placements->where('center_id', $center_id);
        }

        if ($course_id) {
            $placements->where('course_id', $course_id);
        }


        $placements = $placements->where('status', "1")->inRandomOrder()->paginate($count);
        return $placements;
    }
}

if (!function_exists('getRecruterById')) {
    function getRecruterById($id = "")
    {
        $recruiter = DB::table('recruiters')->where('id', $id)->first();
        return $recruiter;
    }
}

if (!function_exists('getStates')) {
    function getStates()
    {
        try {
            $states = State::where('status', 1)->orderBy("name", "asc")->get();
            return $states;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getStateById')) {
    function getStateById($id)
    {
        try {
            $state = State::findOrFail($id);
            return $state;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getCityById')) {
    function getCityById($id)
    {
        try {
            $city = DB::table('cities')->where('id', $id)->first();
            return $city;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getCitiesByStateName')) {
    function getCitiesByStateName($state)
    {
        try {
            $cities = DB::table('cities')
                ->join('states', 'cities.state_id', '=', 'states.id')
                ->where('states.name', $state)
                ->select('cities.*')
                ->get();
            return $cities;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}
if (!function_exists('getCenter')) {
    function getCenter($key = null, $value = null)
    {
        try {
            $center = Center::where($key, $value)->first();
            return $center;
        } catch (\Illuminate\Database\QueryException $e) {
            return $e->getMessage();
        }
    }
}



if (!function_exists('getCenters')) {
    function getCenters($course_id = null, $center_id = null)
    {
        $centers = Cache::rememberForever('centers', function () use ($course_id, $center_id) {
            $centers = DB::table('centers');
            if ($course_id) {
                $centers->where('courses', 'like', '%"' . $course_id . '"%');
            }
            if ($center_id) {
                $centers->where('id', $center_id);
            }

            if (isset($_COOKIE['lng']) && isset($_COOKIE['lat'])) {
                $centers->orderBy(DB::raw('POW((lng-' . $_COOKIE['lng'] . '),2) + POW((lat-' . $_COOKIE['lat'] . '),2)'));
            } else {
                $centers->orderBy("name", "asc");
            }
            $centers = $centers->where('status', "1");
            return $centers->get();
        });
        return $centers;
    }
}

if (!function_exists('getCourseModules')) {
    function getCourseModules($course_id = null, $course_type_id = null)
    {
        return $carriculams = DB::table('curriculums')->where('course_id', $course_id)->get();
    }
}

if (!function_exists('getCenterByCityId')) {
    function getCenterByCityId($city = null, $centername = null)
    {
        $center = DB::table('centers')
            ->join('cities', 'cities.id', '=', 'centers.city_id')
            ->select('centers.id', 'centers.name');
        if ($city) {
            $center->where('cities.name', $city);
        }

        if ($centername) {
            $center->where('centers.name', $centername);
        }

        $center->where('centers.status', '1');
        $center = $center->get();
        return $center;
    }
}

if (!function_exists('getCenterById')) {
    function getCenterById($center_id = null)
    {
        $center = DB::table('centers');
        if ($center_id) {
            $center->where('id', $center_id);
        }
        $center = $center->first();
        return $center;
    }
}

if (!function_exists('getCenterByStateId')) {
    function getCenterByStateId($state = null, $centername = null)
    {
        $center = DB::table('centers')
            ->join('states', 'states.id', '=', 'centers.state_id')
            ->select('centers.id', 'centers.name');
        if ($state) {
            $center->where('states.name', $state);
        }

        if ($centername) {
            $center->where('centers.name', $centername);
        }

        $center->where('centers.status', '1');
        $center = $center->orderBy('name', 'asc')->get();
        return $center;
    }
}

if (!function_exists('getCenterByBucket')) {
    function getCenterByBucket($name = null)
    {
        $bucket = DB::table('center_buckets')->where("name", $name)->first();
        $center_id = json_decode($bucket->center_id);

        $centers = DB::table('centers')
            ->whereIn('id', $center_id)
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();


        return $centers;
    }
}

if (!function_exists('getGallery')) {
    function getGallery($course_id = null, $center_id = null)
    {
        $gallery = DB::table('gallery');
        if ($center_id) {
            $gallery->where("center_id", $center_id);
        }
        $gallery = $gallery->get();
        return $gallery;
    }
}

if (!function_exists('getCourses')) {
    function getCourses($course_type_id = null)
    {
        try {
            $search = (request()->has('search')) ? request()->get('search') : "";
            $courses = DB::table('courses')
                ->join('course_type', 'course_type.id', '=', 'courses.type_id')
                ->select('courses.*', 'courses.name as course_name', 'course_type.name as category', 'course_type.id as category_id');
            if ($search) {
                $courses->where('courses.name', 'like', '%' . $search . '%');
                $courses->orwhere('courses.description', 'like', '%' . $search . '%');
                $courses->orWhere('course_type.name', 'like', '%' . $search . '%');
                $courses->orWhere('course_type.slug', 'like', '%' . $search . '%');
            }
            if ($course_type_id) {
                $courses->whereIn('course_type.id', $course_type_id);
            }
            $courses->where('courses.status', '1');
            $courses = $courses->distinct()
                ->orderBy('courses.id', 'asc')
                ->get();
            return $courses;
            //return view('courses.index',compact('model','courses','courseTypes'));
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getErpCourseCode')) {
    function getErpCourseCode($course_id = null)
    {
        try {
            $course = DB::table('courses');
            if ($course_id) {
                $course->where('id', $course_id);
            }
            return $course = $course->first();
            //return view('courses.index',compact('model','courses','courseTypes'));
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getCourseById')) {
    function getCourseById($course_id = null)
    {
        $course = DB::table('courses');
        if ($course_id) {
            $course->where('id', $course_id);
        }
        $course = $course->first();
        return $course;
    }
}

if (!function_exists('getCourseTypes')) {
    function getCourseTypes()
    {
        try {
            return $courseTypes = CourseType::where('status', 1)->get();
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getCourseCarriculams')) {
    function getCourseCarriculams($id)
    {
        try {
            return $carriculams = Curriculum::where('course_id', $id)->get();
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getEvents')) {
    function getEvents($center_id = null, $pagination = "100")
    {
        try {
            $events = DB::table('events')
                ->join('centers', 'centers.id', '=', 'events.center_id')
                ->select('events.*', 'events.name as event', 'centers.name as center', 'centers.id as center_id', 'centers.slug as center_slug');
            if ($center_id) {
                $events->where('center_id', $center_id);
            }
            $events = $events->where('events.status', '1')
                ->distinct()
                ->orderBy('events.start_date', 'desc')
                ->paginate($pagination);
            return $events;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getJobs')) {
    function getJobs()
    {
        try {
            return $vacancies = Vacancy::where('status', 1)->get();
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getJobTypes')) {
    function getJobTypes()
    {
        try {
            return $jobtypes = JobType::where('status', 1)->get();
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getRadius')) {
    function getRadius($lat, $lon)
    {
        try {
            $R = 3960;  // earth's mean radius
            $rad = '1000';
            // first-cut bounding box (in degrees)
            $maxLat = $lat + rad2deg($rad / $R);
            $minLat = $lat - rad2deg($rad / $R);
            // compensate for degrees longitude getting smaller with increasing latitude
            $maxLon = $lon + rad2deg($rad / $R / cos(deg2rad($lat)));
            $minLon = $lon - rad2deg($rad / $R / cos(deg2rad($lat)));

            $radies = array(
                'lat' => $lat,
                'lon' => $lon,
                'maxLat' => number_format((float) $maxLat, 6, '.', ''),
                'minLat' => number_format((float) $minLat, 6, '.', ''),
                'maxLon' => number_format((float) $maxLon, 6, '.', ''),
                'minLon' => number_format((float) $minLon, 6, '.', ''),
            );
            return $radies;
        } catch (\Illuminate\Database\QueryException $e) {
            throw $e;
        }
    }
}

if (!function_exists('getBlogs')) {
    function getBlogs($ids = null, $limit = 100, $offset = 0)
    {
        try {

            $post = array();
            $includes = '';
            if ($ids != null) {
                $ids = implode(",", json_decode($ids, true));
                $includes = "include=" . $ids;
            }
            $url = env("APP_URL") . "/blog/wp-json/wp/v2/posts?" . $includes . "&per_page=" . $limit . "&offset=" . $offset . "&_fields=&_fields=title,excerpt,featured_media,date,link,author,categories&date&order=desc";
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);
            curl_close($curl);
            $post = json_decode($resp);

            foreach ($post as $key => $value) {

                $url = "https://www.icajobguarantee.com/blog/wp-json/wp/v2/media/" . $value->featured_media;

                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_URL, $url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

                //for debug only!
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

                $resp = curl_exec($curl);
                curl_close($curl);
                $media = json_decode($resp);
                $post[$key]->source_url = ($media->source_url) ? $media->source_url : "";
            }

            return $post;
        } catch (\Throwable $th) {
            var_dump($th);
        }
    }
}

if (!function_exists('getBlogCategories')) {
    function getBlogCategories($ids = null, $limit = 100, $offset = 0)
    {
        try {
            $categories = array();
            $includes = '';
            if ($ids != null) {
                $ids = implode(",", json_decode($ids, true));
                $includes = "include=" . $ids;
            }
            $url = env("APP_URL") . "/blog/wp-json/wp/v2/categories?" . $includes . "&per_page=" . $limit . "&offset=" . $offset;
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $resp = curl_exec($curl);
            curl_close($curl);
            $categories = json_decode($resp);

            return $categories;
        } catch (\Throwable $th) {
            var_dump($th);
        }
    }
}

if (!function_exists('getNews')) {
    function getNews()
    {
        try {
            $news = DB::table('news')->where('status', "1")->get();
            return $news;
        } catch (\Throwable $th) {
            var_dump($th);
        }
    }
}

if (!function_exists('getTags')) {
    function getTags()
    {
        $tags = Tag::orderBy("id", "DESC")->take(10)->get();
        return $tags;
    }
}

if (!function_exists('getCategories')) {
    function getCategories()
    {
        $categories = Category::orderBy("id", "DESC")->take(10)->get();
        return $categories;
    }
}

if (!function_exists('getUtmCampaign')) {
    function getUtmCampaign($params = null)
    {
        if (request()->has('utm_campaign')) {
            return request()->get('utm_campaign');
        }
        return ($params) ? $params : get_theme_setting('utm_campaign');
    }
}

if (!function_exists('getUtmSource')) {
    function getUtmSource($params = null)
    {
        if (request()->has('utm_source')) {
            return request()->get('utm_source');
        }
        return ($params) ? $params : get_theme_setting('utm_source');
    }
}

if (!function_exists('getCommunicationMedium')) {
    function getCommunicationMedium($params = null)
    {
        if (request()->has('lead_type')) {
            return request()->get('lead_type');
        }
        return ($params) ? $params : get_theme_setting('lead_type');
    }
}

if (!function_exists('encryption')) {
    function encryption($plainText, $key)
    {
        $key = hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        $encryptedText = bin2hex($openMode);
        return $encryptedText;
    }
}

if (!function_exists('decryption')) {
    function decryption($encryptedText, $key)
    {
        $key = hextobin(md5($key));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $encryptedText = hextobin($encryptedText);
        $decryptedText = openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        return $decryptedText;
    }
}

if (!function_exists('hextobin')) {
    function hextobin($hexString)
    {
        $length = strlen($hexString);
        $binString = "";
        $count = 0;
        while ($count < $length) {
            $subString = substr($hexString, $count, 2);
            $packedString = pack("H*", $subString);
            if ($count == 0) {
                $binString = $packedString;
            } else {
                $binString .= $packedString;
            }

            $count += 2;
        }
        return $binString;
    }
}

if (!function_exists('random_strings')) {
    function random_strings($length_of_string)
    {

        // String of all alphanumeric character
        $str_result = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        // Shuffle the $str_result and returns substring
        // of specified length
        return substr(
            str_shuffle($str_result),
            0,
            $length_of_string
        );
    }
}

if (!function_exists('intToRoman')) {
    function intToRoman($num)
    {
        $map = [
            'M' => 1000,
            'CM' => 900,
            'D' => 500,
            'CD' => 400,
            'C' => 100,
            'XC' => 90,
            'L' => 50,
            'XL' => 40,
            'X' => 10,
            'IX' => 9,
            'V' => 5,
            'IV' => 4,
            'I' => 1
        ];

        $result = '';
        foreach ($map as $roman => $value) {
            while ($num >= $value) {
                $result .= $roman;
                $num -= $value;
            }
        }
        return $result;
    }
}

if(!function_exists('curl_function')) {
    function curl_function($url, $data = null)
    {
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);
        return json_decode($resp, true);
    }
}

if(!function_exists('curl_post_function')) {
    function curl_post_function($url, $data = null, $headers = null)
    {
        if(empty($headers)){
            $headers = [
                "Content-Type: application/json"
            ];
        }
        $data = json_encode($data);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);
        return json_decode($resp, true);
    }
}

if (!function_exists('menu')) {
    function menu($machine_name, $view = 'components.menu')
    {
        $menu = \App\Models\Menu::with(['parent_items.children' => function($query) {
            $query->where('status', 1);
        }])
        ->where('machine_name', $machine_name)
        ->where('status', 1)
        ->first();

        if (!$menu) {
            return '';
        }

        return view($view, ['items' => $menu->parent_items->where('status', 1)])->render();
    }
}

if (!function_exists('getGoogleReviews')) {
    function getGoogleReviews($centerId = null, $courseId = null, $limit = 27, $offset = 0, $filters = [])
    {
        if (empty($centerId) && request()->filled('center_id')) {
            $centerId = request('center_id');
        }

        $review = Review::with('center')->where('status', 1)->whereHas('center', function ($query) {
            $query->whereNot('status', '-1');
        });

        if (!empty($centerId)) {
            if ($centerId instanceof \App\Models\Center) {
                $resolvedCenterId = $centerId->id;
            } elseif (is_numeric($centerId)) {
                $resolvedCenterId = (int) $centerId;
            } else {
                $center = Center::where('uuid', $centerId)->first();
                $resolvedCenterId = $center ? $center->id : null;
            }

            if ($resolvedCenterId) {
                $review->where('center_id', $resolvedCenterId);
            } else {
                $review->whereRaw('1 = 0');
            }
        }

        if (!empty($courseId)) {
            $review->where('course_id', $courseId);
        }

        $filterType = $filters['filter'] ?? null;
        $ratingVal  = $filters['rating'] ?? null;
        $keyword    = $filters['keyword'] ?? null;

        if ($filterType === '5star') {
            $review->whereRaw('ROUND(rating) = 5');
        } elseif (!empty($ratingVal)) {
            $review->whereRaw('ROUND(rating) = ?', [(int) $ratingVal]);
        }

        if ($filterType === 'photos') {
            $review->withPhotos();
        }

        if (!empty($keyword)) {
            $kw = trim($keyword);
            $review->where(function ($q) use ($kw) {
                $q->where('author_name', 'like', "%{$kw}%")
                  ->orWhere('review_text', 'like', "%{$kw}%")
                  ->orWhere('comment', 'like', "%{$kw}%")
                  ->orWhere('course_tag', 'like', "%{$kw}%");
            });
        }

        $total = (clone $review)->count();
        $starCountsinPercents = [
            5 => 0,
            4 => 0,
            3 => 0,
            2 => 0,
            1 => 0,
        ];

        if ($total > 0) {
            $starCounts = (clone $review)
                ->selectRaw('ROUND(rating) as star, COUNT(*) as cnt')
                ->groupByRaw('ROUND(rating)')
                ->get();

            foreach ($starCounts as $row) {
                $star = (int) $row->star;
                if (isset($starCountsinPercents[$star])) {
                    $starCountsinPercents[$star] = round(($row->cnt / $total) * 100);
                }
            }
        }
        $avgRating = $total > 0
            ? number_format((float) (clone $review)->avg('rating'), 1, '.', '')
            : '0.0';

        $reviews = (clone $review)
            ->latest('review_time')
            ->latest('id')
            ->skip(max(0, (int) $offset))
            ->take(max(1, (int) $limit))
            ->get();

        $reviewParams = [
            'total'                => $total,
            'reviews'              => $reviews,
            'rating'               => $avgRating,
            'starCountsinPercents' => $starCountsinPercents,
            'has_more'             => ((int) $offset + $reviews->count()) < $total,
        ];
        return $object = (object) $reviewParams;
    }
}

if (!function_exists('getPosts')) {
    function getPosts($params = null)
    {
        try {
            $centerId = null;
            $topicType = null;
            $search = null;
            $perPage = 12;

            if ($params instanceof \Illuminate\Http\Request) {
                $centerId = $params->input('center_id');
                $topicType = $params->input('topic_type');
                $search = $params->input('search');
                $perPage = (int)$params->input('per_page', 12);
            } elseif (is_array($params)) {
                $centerId = $params['center_id'] ?? null;
                $topicType = $params['topic_type'] ?? null;
                $search = $params['search'] ?? null;
                $perPage = (int)($params['per_page'] ?? 12);
            } elseif (!empty($params)) {
                $centerId = $params;
            }

            if (empty($centerId) && request()->filled('center_id')) {
                $centerId = request('center_id');
            }
            if (empty($topicType) && request()->filled('topic_type')) {
                $topicType = request('topic_type');
            }
            if (empty($search) && request()->filled('search')) {
                $search = request('search');
            }

            $query = Post::with('center')->where('status', 1);

            if (!empty($centerId)) {
                if (is_numeric($centerId)) {
                    $query->where('center_id', $centerId);
                } else {
                    $query->where('place_id', $centerId);
                }
            }

            if (!empty($topicType) && strtolower($topicType) !== 'all') {
                $query->where('topic_type', strtoupper($topicType));
            }

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('summary', 'like', "%{$search}%")
                      ->orWhere('centre_title', 'like', "%{$search}%")
                      ->orWhereHas('center', function ($cq) use ($search) {
                          $cq->where('name', 'like', "%{$search}%")
                             ->orWhere('title', 'like', "%{$search}%");
                      });
                });
            }

            $dbPosts = $query->latest('create_time')->latest('id')->paginate($perPage);

            if ($dbPosts->total() > 0) {
                return $dbPosts;
            }

            return get_sample_gmb_posts($perPage);
        } catch (\Exception $e) {
            return get_sample_gmb_posts(12);
        }
    }
}

if (!function_exists('get_sample_gmb_posts')) {
    function get_sample_gmb_posts($perPage = 12)
    {
        $items = [
            (object)[
                'id'              => 1,
                'post_id'         => 'gmb_post_001',
                'summary'         => '🎉 Special Admissions Week at ICA Edu Skills! Enroll in our flagship Certified Industrial Accountant (CIA) course this month and get 100% Guaranteed Job Placement support + Free SAP FICO User Certification module. Limited seats per batch. Visit our nearest training center today or call to claim your scholarship!',
                'topic_type'      => 'OFFER',
                'state'           => 'LIVE',
                'centre_title'    => 'ICA Edu Skills - Kolkata Head Office',
                'place_id'        => 'ChIJZy0u3W53AjoRQ1ZJpw_lQGY',
                'center_id'       => null,
                'center'          => null,
                'featured_image'  => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80',
                'image_url'       => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800&q=80',
                'cta_action_type' => 'SIGN_UP',
                'cta_button_text' => 'Sign Up',
                'cta_button_url'  => url('/courses'),
                'cta_url'         => url('/courses'),
                'search_url'      => 'https://maps.google.com/?q=ICA+Edu+Skills',
                'call_to_action'  => ['actionType' => 'SIGN_UP', 'url' => url('/courses')],
                'event'           => null,
                'offer'           => ['couponCode' => 'ICAFALL2026', 'termsConditions' => 'Valid for new admissions this month across all centers.'],
                'create_time'     => \Carbon\Carbon::now()->subDays(1),
                'update_time'     => \Carbon\Carbon::now()->subDays(1),
            ],
            (object)[
                'id'              => 2,
                'post_id'         => 'gmb_post_002',
                'summary'         => '📢 Upcoming Mega Job Fair & Finance Placement Drive! Over 50+ Top Accounting & Financial Corporate Recruiters are hiring directly from ICA Edu Skills. Open for fresh graduates, B.Com, M.Com, and accounting aspirants. Bring your resume and interview on-spot!',
                'topic_type'      => 'EVENT',
                'state'           => 'LIVE',
                'centre_title'    => 'ICA Edu Skills - Delhi South Extension Center',
                'place_id'        => 'ChIJDelhiCenterSample',
                'center_id'       => null,
                'center'          => null,
                'featured_image'  => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=800&q=80',
                'image_url'       => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=800&q=80',
                'cta_action_type' => 'BOOK',
                'cta_button_text' => 'Book Now',
                'cta_button_url'  => url('/placements'),
                'cta_url'         => url('/placements'),
                'search_url'      => 'https://maps.google.com/?q=ICA+Edu+Skills',
                'call_to_action'  => ['actionType' => 'BOOK', 'url' => url('/placements')],
                'event'           => ['title' => 'Pan-India Finance Placement Drive 2026', 'schedule' => ['startDate' => 'Nov 28, 2026', 'endDate' => 'Nov 29, 2026']],
                'offer'           => null,
                'create_time'     => \Carbon\Carbon::now()->subDays(3),
                'update_time'     => \Carbon\Carbon::now()->subDays(3),
            ],
            (object)[
                'id'              => 3,
                'post_id'         => 'gmb_post_003',
                'summary'         => 'Master GST, Income Tax Returns (ITR), TDS Filing, and TallyPrime with 100% Practical Simulated Training at ICA Edu Skills. Our curriculum is curated by Chartered Accountants and industry veterans to make you job-ready in 90 days. Next weekend batch starting this Saturday!',
                'topic_type'      => 'STANDARD',
                'state'           => 'LIVE',
                'centre_title'    => 'ICA Edu Skills - Mumbai Andheri West Center',
                'place_id'        => 'ChIJMumbaiCenterSample',
                'center_id'       => null,
                'center'          => null,
                'featured_image'  => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
                'image_url'       => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
                'cta_action_type' => 'LEARN_MORE',
                'cta_button_text' => 'Learn More',
                'cta_button_url'  => url('/courses'),
                'cta_url'         => url('/courses'),
                'search_url'      => 'https://maps.google.com/?q=ICA+Edu+Skills',
                'call_to_action'  => ['actionType' => 'LEARN_MORE', 'url' => url('/courses')],
                'event'           => null,
                'offer'           => null,
                'create_time'     => \Carbon\Carbon::now()->subDays(5),
                'update_time'     => \Carbon\Carbon::now()->subDays(5),
            ],
            (object)[
                'id'              => 4,
                'post_id'         => 'gmb_post_004',
                'summary'         => 'Congratulations to our 140+ students from the October batch who successfully secured placements at top MNCs including PwC, EY, Deloitte, and Genpact as Tax Associates and Financial Analysts! Your dedication and our Any Time Job (ATJ) support paved the way to success. 💼🎓',
                'topic_type'      => 'STANDARD',
                'state'           => 'LIVE',
                'centre_title'    => 'ICA Edu Skills - Bengaluru Center',
                'place_id'        => 'ChIJBengaluruCenterSample',
                'center_id'       => null,
                'center'          => null,
                'featured_image'  => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80',
                'image_url'       => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80',
                'cta_action_type' => 'LEARN_MORE',
                'cta_button_text' => 'Learn More',
                'cta_button_url'  => url('/placements'),
                'cta_url'         => url('/placements'),
                'search_url'      => 'https://maps.google.com/?q=ICA+Edu+Skills',
                'call_to_action'  => ['actionType' => 'LEARN_MORE', 'url' => url('/placements')],
                'event'           => null,
                'offer'           => null,
                'create_time'     => \Carbon\Carbon::now()->subDays(7),
                'update_time'     => \Carbon\Carbon::now()->subDays(7),
            ],
            (object)[
                'id'              => 5,
                'post_id'         => 'gmb_post_005',
                'summary'         => 'Free Masterclass: "Future of Accounting & ERP with SAP S/4HANA & Business Automation". Learn from industry veterans about how cloud ERP and automated taxation systems are transforming corporate financial roles. Free entry, certificate of participation for all attendees.',
                'topic_type'      => 'EVENT',
                'state'           => 'LIVE',
                'centre_title'    => 'ICA Edu Skills - Pune Shivaji Nagar Center',
                'place_id'        => 'ChIJPuneCenterSample',
                'center_id'       => null,
                'center'          => null,
                'featured_image'  => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80',
                'image_url'       => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80',
                'cta_action_type' => 'BOOK',
                'cta_button_text' => 'Book Now',
                'cta_button_url'  => url('/events'),
                'cta_url'         => url('/events'),
                'search_url'      => 'https://maps.google.com/?q=ICA+Edu+Skills',
                'call_to_action'  => ['actionType' => 'BOOK', 'url' => url('/events')],
                'event'           => ['title' => 'SAP S/4HANA & ERP Cloud Masterclass', 'schedule' => ['startDate' => 'Dec 05, 2026', 'endDate' => 'Dec 05, 2026']],
                'offer'           => null,
                'create_time'     => \Carbon\Carbon::now()->subDays(9),
                'update_time'     => \Carbon\Carbon::now()->subDays(9),
            ],
            (object)[
                'id'              => 6,
                'post_id'         => 'gmb_post_006',
                'summary'         => 'Early Bird Discount on Advanced TallyPrime with E-Way Bill & E-Invoicing! Upgrade your practical bookkeeping skills with live industry scenarios and dual certification from ICA Edu Skills. Applicable for morning and evening batches.',
                'topic_type'      => 'OFFER',
                'state'           => 'LIVE',
                'centre_title'    => 'ICA Edu Skills - Hyderabad Dilsukhnagar Center',
                'place_id'        => 'ChIJHyderabadCenterSample',
                'center_id'       => null,
                'center'          => null,
                'featured_image'  => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80',
                'image_url'       => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80',
                'cta_action_type' => 'SIGN_UP',
                'cta_button_text' => 'Sign Up',
                'cta_button_url'  => url('/courses'),
                'cta_url'         => url('/courses'),
                'search_url'      => 'https://maps.google.com/?q=ICA+Edu+Skills',
                'call_to_action'  => ['actionType' => 'SIGN_UP', 'url' => url('/courses')],
                'event'           => null,
                'offer'           => ['couponCode' => 'TALLY2026', 'termsConditions' => 'Applicable on spot registrations.'],
                'create_time'     => \Carbon\Carbon::now()->subDays(12),
                'update_time'     => \Carbon\Carbon::now()->subDays(12),
            ],
        ];

        $page = (int)request()->input('page', 1);
        $total = count($items);
        $offset = ($page - 1) * $perPage;
        $sliced = array_slice($items, $offset, $perPage);

        return new \Illuminate\Pagination\LengthAwarePaginator(
            $sliced,
            $total,
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }
}

if (!function_exists('getCenterPosts')) {
    function getCenterPosts($centerId = null, $limit = 10)
    {
        try {
            $posts = Post::where('center_id', $centerId)->latest('id')->take($limit)->get();
            if ($posts->isNotEmpty()) {
                return $posts;
            }
        } catch (\Exception $e) {
            // DB not available or exception, fallback to sample posts
        }
    }
}

if (!function_exists('formatGmbEventSchedule')) {
    function formatGmbEventSchedule($schedule): string
    {
        if (empty($schedule)) {
            return '';
        }

        if (is_string($schedule)) {
            return $schedule;
        }

        if (!is_array($schedule)) {
            return '';
        }

        $formatDatePart = static function ($date): string {
            if (empty($date)) {
                return '';
            }
            if (is_string($date)) {
                return $date;
            }
            if (is_array($date) && isset($date['year'], $date['month'], $date['day'])) {
                try {
                    return \Carbon\Carbon::createFromDate((int)$date['year'], (int)$date['month'], (int)$date['day'])->format('M d, Y');
                } catch (\Exception $e) {
                    return implode('-', array_filter([$date['year'] ?? null, $date['month'] ?? null, $date['day'] ?? null]));
                }
            }
            return '';
        };

        $start = $formatDatePart($schedule['startDate'] ?? null);
        $end   = $formatDatePart($schedule['endDate'] ?? null);

        if ($start && $end && $start !== $end) {
            return $start . ' - ' . $end;
        }

        return $start ?: $end;
    }
}

function timeAgo($datetime)
{
    $diff = time() - strtotime($datetime);

    $units = [
        31536000 => 'year',
        2592000  => 'month',
        604800   => 'week',
        86400    => 'day',
        3600     => 'hour',
        60       => 'minute',
        1        => 'second'
    ];

    foreach ($units as $seconds => $unit) {
        if ($diff >= $seconds) {
            $value = floor($diff / $seconds);
            return $value . ' ' . $unit . ($value > 1 ? 's' : '') . ' ago';
        }
    }

    return 'Just now';
}