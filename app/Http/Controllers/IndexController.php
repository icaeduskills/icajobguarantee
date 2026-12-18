<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Course;
use App\Models\CourseType;
use App\Models\Center;
use App\Models\City;
use App\Models\State;
use App\Models\Pincode;
use App\Models\Lead;
use App\Models\Brochure;
use App\Jobs\SendEmailJob;
use App\Mail\NotifyMail;
use App\Jobs\ExtraaedgeApiRequest;
use App\Models\LeadRefer;
use Mail;
use Cookie;
use Session;
use App\Traits\LeadSubmitAfterProcess;
use App\Models\Webinar;
use App\Models\Review;

class IndexController extends Controller
{
    use LeadSubmitAfterProcess;
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function __construct()
    {
        $this->layout = check_device("mobile") ? "mobile." : "";
    }

    public function index(Request $request)
    {
        try {
            $request->session()->get("userData");
            $courses = Cache::rememberForever('accounting-courses', function () {
                return DB::table("courses")
                    ->join("course_type", "course_type.id", "=", "courses.type_id")
                    ->select(
                        "courses.*",
                        "courses.name as course_name",
                        "course_type.id as category_id",
                        "course_type.name as category",
                        "course_type.slug as categorySlug"
                    )
                    ->where("courses.status", "1")
                    ->distinct()
                    ->orderBy("courses.id", "asc")
                    ->get();
            });

            $courseTypes = Cache::rememberForever('course-type', function () {
                CourseType::where("status", 1)->get();
            });

            $blogs = [];
            $contentMain = (object) ['enable_otp' => 1];
            return view("index", compact("courses", "courseTypes", "blogs", "contentMain"));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function getCenter(Request $request)
    {
        try {
            $data = $request->all();
            $center = Center::where("id", $data["center_id"])->first()->name;
            return response()->json($center, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e->getMessage(), $this->_statusErr);
        }
    }

    public function getCenterByPincode(Request $request)
    {
        $data = $request->all();
        $response = [];
        $pincode = DB::table("pincodes")
            ->select("group_concat(pincodes.name)")
            ->get()
            ->toArray();

        return response()->json($pincode, $this->_statusOK);
    }

    public function submitMobileOtp(Request $request)
    {
        try {
            $data = $request->all();
            $otpvalue = rand(1111, 9999);
            $lastdigit = substr($_POST["mobile"], -4);

            $url = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=false&from=ICAEDU&to=" . $_POST["mobile"] . "&text=" . $otpvalue . "+is+your+One+Time+Password+%28OTP%29+for+course+enquiry+at+ICA+Edu+Skills+Pvt+Ltd.+for+the+mobile+number+xxxxxx" . $lastdigit . ".+Thank+you+for+your+inquiry.%0D%0A&dltContentId=1207173138503092263&dltPrincipalEntityId=1201159245568554682";

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            $headers = array(
                "Accept: */*",
            );
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $response = curl_exec($curl);
            $otpData = [
                "lastdigit" => $lastdigit,
                "otp_value" => $otpvalue,
            ];

            if (isset($data['email_id'])) {
                $this->submitEmailOtpByBrevo($otpvalue, $data['email_id']);
            }

            if ($response) {
                $otpData["status"] = "success";
            } else {
                $otpData["status"] = "failed";
            }

            return response()->json($otpData, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function submitEmailOtpByBrevo($otp, $email)
    {
        try {
            $apiData = [
                "sender" => [
                    "name" => "ICA Edu Skills",
                    "email" => "info@icajobguarantee.com",
                ],
                "replyTo" => [
                    "name" => "ICA Edu Skills",
                    "email" => "no-reply@icajobguarantee.com",
                ],
                "params" => [
                    "FIRSTNAME" => "123456",
                ],
                "to" => [["email" => $email, "name" => "Student"]],
                "bcc" => [["email" => "proloy@icagroup.in", "name" => "Proloy Ghosh"]],
                "templateId" => 289,
            ];

            $url = "https://api.brevo.com/v3/smtp/email";
            $curl = curl_init();
            $data = json_encode($apiData);
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            $brevoApiKey = get_theme_setting('brevo-api-key');
            $brevoApiKey = ($brevoApiKey && $brevoApiKey !== 'null') ? $brevoApiKey : '';
            $headers = ["Content-Type: application/json", 'accept: application/json', 'api-key: ' . $brevoApiKey];
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            $resp = curl_exec($curl);
            curl_close($curl);

            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;

            var_dump($e);
        }
    }

    function insertLeadRecord(Request $request)
    {
        try {
            $postData = $request->all();
            $nameArray = explode(" ", $postData["name"]);
            $postData["firstname"] = current(explode(" ", $postData["name"]));
            unset($nameArray["0"]);
            $postData["lastname"] = implode(" ", $nameArray);
            if (isset($postData["center"]) && $postData["center"] != "") {
                $city = Center::select("city_id")->where("name", $postData["center"])->where("status", 1)->first();
                $postData["city"] = City::where("id", $city->city_id)->first()->name;
            } else {
                //center by pincode
                $pincode = DB::table("pincodes")
                    ->leftjoin("centers", "pincodes.center_id", "=", "centers.id")
                    ->leftjoin("cities", "centers.city_id", "=", "cities.id")
                    ->leftjoin("states", "cities.state_id", "=", "states.id")
                    ->select("centers.name as center", "cities.name as city", "states.id as state_id")
                    ->where("pincodes.name", $postData["pincode"])
                    ->where("centers.status", 1)
                    ->inRandomOrder()
                    ->first();
                $postData["city"] = $pincode ? $pincode->city : "";
                $postData["center"] = $pincode ? $pincode->center : "unknown";
            }

            $postData["role"] = "b2c";
            $lead = Lead::create($postData);
            return response()->json($lead, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function captureLead(Request $request)
    {
        try {
            $postData = $request->all();
            $request->validate([
                "name" => "required",
                "mobile" => "required",
            ]);

            if($postData["lead_id"] != '') {
                $leadFromdb = Lead::findOrFail($postData["lead_id"]);
            }

            // is lead input otp
            if($postData["verify_otp"] != '') {
                $leadFromdb->update(['otp_status' => "1"]);
            }

            if($postData["store_area"] == 1) {
                $nameArray = explode(" ", $postData["name"]);
                $postData["firstname"] = current(explode(" ", $postData["name"]));
                unset($nameArray["0"]);
                $postData["lastname"] = implode(" ", $nameArray);
                $postData["city"] = $leadFromdb->city;
                $postData["center"] = $leadFromdb->center;
                $eeResponse = $this->b2cLeadCaptureToExtraage($postData);
                $agnyxResponse = $this->b2cLeadCaptureLeadToAgnyx($postData);
                $response = [
                    'crm_status' => ($eeResponse['result'] == "Success")?"1":"0",
                    'crm_response' => $eeResponse,
                    'agnyx_status' => ($agnyxResponse['code'] == 200)?"1":"0",
                    'agnyx_response' => $agnyxResponse
                ];
                $leadFromdb->update($response);
            }

            if ($postData['whatsapp_campaign_name'] != '') {
                $this->cognoai_api_calling($postData);
            }
            if (isset($postData["course_id"]) && $postData["course_id"] == '2') {
                $this->sendEmailBrochureByBrevo(363, $postData);
            } else {
                $this->sendEmailBrochureByBrevo(136, $postData);
            }
            $this->thankyouNotication($postData);
            $brochure_id = $postData["brochure_id"] ? $postData["brochure_id"] : get_theme_setting("brochure_id");
            $mediaId = Brochure::select("attachment")->where("id", $brochure_id)->first()->attachment;
            $brochure_path = getAttachmentUrl($mediaId);

            if (get_theme_setting("ajax_submit") == 1) {
                return response()->json($brochure_path, $this->_statusOK);
            } else {
                return redirect("/thank-you");
            }
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function captureJobApplication(Request $request)
    {
        try {
            $postData = $request->all();
            $validatedData = $request->validate([
                "name" => "required",
                "mobile" => "required",
            ]);

            $mail = Mail::send(
                "email.jobApplicationTemplate",
                $postData,
                function ($m) use ($postData) {
                    $m->from("connect@icajobguarantee.com", "ICA Edu Skils");
                    $m->to("deeptarshi.dasgupta@icagroup.in", "Deeptarshi Dasgupta - General Manager-HR")->subject(
                        "New Job has been submitted"
                    );
                }
            );

            return response()->json($postData, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function walkingLeadCaptureToExtraage($postData)
    {

        $qualification = json_decode($postData["qualification"]);
        $batchApplied = current($qualification->degree);
        $university = current($qualification->board);
        //experience

        $experience = json_decode($postData["experience"]);
        $experience = current($experience->duration);
        $know_from = implode(",", json_decode($postData["know_from"]));
        $apiData = [
            "AuthToken" => "ICA-06-12-2017",
            "Source" => "ica",
            "FirstName" => $postData["name"],
            "Email" => $postData["email"],
            "MobileNumber" => $postData["mobile"],
            "DateOfBirth" => $postData["dob"],
            "Address" => $postData["address"],
            "PinCode" => $postData["pincode"],
            "State" => $postData["state"],
            "City" => $postData["city"],
            "FathersName" => $postData["parent_name"],
            "FathersPhoneNumber" => $postData["parent_mobile"],
            "BatchApplied" => $batchApplied,
            "Textb4" => $university,
            "Experience" => $experience,
            "Field14" => $know_from,
        ];

        $url = "https://prodivrapi.extraaedge.com/api/WebHook/addLead";
        $curl = curl_init();
        $data = json_encode($apiData);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $headers = ["Content-Type: application/json"];
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $resp = curl_exec($curl);
        curl_close($curl);
        return response()->json($resp, $this->_statusOK);
    }

    public function thankyou()
    {
        try {
            return view("thank-you");
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function sendEmailBrochureBackup($postData)
    {
        try {

            $details = [
                'title' => 'Success',
                'content' => 'This is an email testing using Laravel-Brevo',
                'name' => $postData["name"],
                'email' => $postData["email"],
            ];

            $mail = \Mail::to($postData["email"], $postData["name"])->send(new \App\Mail\NotifyMail($details));

            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;

            var_dump($e);
        }
    }

    public function sendEmailBrochureByBrevo($templateId = 136, $postData)
    {
        try {

            $apiData = [
                "sender" => [
                    "name" => "ICA Edu Skills",
                    "email" => "info@icajobguarantee.com",
                ],
                "replyTo" => [
                    "name" => "ICA Edu Skills",
                    "email" => "no-reply@icajobguarantee.com",
                ],
                "params" => [
                    "FIRSTNAME" => $postData["name"],
                ],
                "to" => [["email" => $postData["email"], "name" => $postData["name"]]],
                "bcc" => [["email" => "proloy@icagroup.in", "name" => "Proloy Ghosh"]],
                "templateId" => $templateId,
            ];

            $url = "https://api.brevo.com/v3/smtp/email";
            $curl = curl_init();
            $data = json_encode($apiData);
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $brevoApiKey = get_theme_setting('brevo-api-key');
            $brevoApiKey = ($brevoApiKey && $brevoApiKey !== 'null') ? $brevoApiKey : '';
            $headers = ["Content-Type: application/json", 'accept: application/json', 'api-key: ' . $brevoApiKey];
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            $resp = curl_exec($curl);
            curl_close($curl);

            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;

            var_dump($e);
        }
    }

    public function updateLeadStatus($id)
    {
        try {
            $data = [
                'status' => "1"
            ];
            $event = LeadRefer::findOrFail($id);
            $event->update($data);
            $thankYouMsg = "Thank You Lead Will be added to your account shortly";

            return view("thank-you", compact('thankYouMsg'));
        } catch (\Illuminate\Database\QueryException $e) {
            print_r($e);
        }
    }

    public function reviews(Request $request)
    {
        $centerId = $request->input('center_id');
        $courseId = $request->input('course_id');
        $limit    = min(50, max(1, (int) $request->input('limit', 27)));
        $offset   = max(0, (int) $request->input('offset', 0));
        $filters  = [
            'filter'  => $request->input('filter'),
            'rating'  => $request->input('rating'),
            'keyword' => $request->input('keyword'),
        ];

        $googleReviews = getGoogleReviews($centerId, $courseId, $limit, $offset, $filters);
        $avatarColors  = ['#4285F4', '#34A853', '#EA4335', '#FBBC05', '#7B1FA2', '#009688', '#FF6D00'];

        $html = '';
        foreach ($googleReviews->reviews as $i => $rev) {
            $html .= view('components.google-review-card', [
                'rev'          => $rev,
                'index'        => $offset + $i,
                'avatarColors' => $avatarColors,
            ])->render();
        }

        return response()->json([
            'status'      => 'success',
            'html'        => $html,
            'count'       => $googleReviews->reviews->count(),
            'total'       => $googleReviews->total,
            'has_more'    => $googleReviews->has_more,
            'next_offset' => $offset + $googleReviews->reviews->count(),
            'reviews'     => $googleReviews->reviews,
        ]);
    }
}