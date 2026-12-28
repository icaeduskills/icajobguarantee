<?php

namespace App\Traits;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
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
use Cookie;
use Session;
use Mail;
trait LeadSubmitAfterProcess
{
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function sendJobFairEmailNotification($postData)
    {
        try {
            $center = Center::where('name', $postData['center'])->first();
            $details = [
                'name' => $postData["name"],
                'email' => $postData["email"],
                'center_name' => $center->name,
                'center_address' => $center->address,
                'center_mobile' => $center->mobile,
            ];
            $mail = \Mail::to($postData["email"], $postData["name"])->send(new \App\Mail\JobFairNotification($details));

            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e);
        }
    }

    public function b2cLeadCaptureToExtraage($postData)
    {
        $apiData = [
            "AuthToken" => "ICA-06-12-2017",
            "Source" => "ica",
            "FirstName" => $postData["firstname"],
            "LastName" => $postData["lastname"],
            "Email" => $postData["email"],
            "MobileNumber" => $postData["mobile"],
            "DateOfBirth" => isset($postData["date_of_birth"]) ? $postData["date_of_birth"] : "",
            "AlternateMobileNumber" => isset($postData["alternate_mobile_number"]) ? $postData["alternate_mobile_number"] : "",
            "Center" => isset($postData["city"]) ? $postData["city"] : "",
            "Location" => isset($postData["center"]) ? $postData["center"] : "",
            "Pincode" => isset($postData["pincode"])
                ? $postData["pincode"]
                : "",
            "LeadType" => $postData["lead_type"],
            "LeadSource" => $postData["utm_source"],
            "LeadName" => $postData["utm_campaign"],
            "Entity4" => isset($postData["course_id"])
                ? getErpCourseCode($postData["course_id"])->course_erp_code
                : "Not Decided Yet",
            "EducationalQualification" => $postData["source_url"],
            "Experience" => isset($postData["experience"]) ? $postData["experience"] : "",
            "Textb1" => $postData["utm_term"],
            "Field3" => $postData["utm_device"],
            "Textb2" => $postData["utm_adgroup"],
            "Textb3" => $postData["utm_content"],
            "Textb10" => $postData["utm_creative"],
            "BatchApplied" => isset($postData["qualification"]) ? $postData["qualification"] : "",
            "Textb4" => isset($postData["institute"]) ? $postData["institute"] : "",
            "textb7" => isset($postData["gclid"]) ? $postData["gclid"] : "",
            "textb8" => isset($postData["fbclid"]) ? $postData["fbclid"] : "",
            "Remarks" => '',
        ];

        if (isset($postData["institute"]) && $postData["institute"] == "Other") {
            $apiData['Textb4'] = $postData['institute'] . ':' . $postData["other_institute"];
        }

        if (isset($postData["experience"]) && $postData["experience"] == "Other") {
            $apiData['Experience'] = $postData['experience'] . ':' . $postData["other_experience"];
        }
        if (isset($postData["occupation"])) {
            $apiData['Remarks'] = $apiData['Remarks'] . ' ' . $postData["occupation"];
        }
        if (isset($postData["career_option"])) {
            $apiData['Remarks'] = $apiData['Remarks'] . ' ' . $postData["career_option"];
        }
        if (isset($postData["career_option"]) && $postData["career_option"] == "Other") {
            $apiData['Remarks'] = " " . $apiData['Remarks'] . ' :' . $postData["other_career_option"];
        }
        if (isset($postData["year_of_study"])) {
            $apiData['Remarks'] = $apiData['Remarks'] . ' Year of Study:' . $postData["year_of_study"];
        }

        $url = "https://prodivrapi.extraaedge.com/api/WebHook/addLead";
        $resp = curl_post_function($url, $apiData);
        return $resp;
    }

    public function b2cLeadCaptureLeadToAgnyx($postData)
    {
        $url = "https://agnyx-crm.dm-teamlead.workers.dev/api/crm/lead/v1/create";
        $apiData = [
            "name"              => $postData["name"] ?? trim(($postData["firstname"] ?? "") . " " . ($postData["lastname"] ?? "")),
            "email"             => $postData["email"] ?? "",
            "country_dial_code" => $postData["country_dial_code"] ?? "+91",
            "mobile"            => $postData["mobile"] ?? "",
            "source"            => $postData["utm_source"] ?? ($postData["source"] ?? ""),
            "lcm"               => $postData["lead_type"] ?? ($postData["lcm"] ?? ""),
            "campaign"          => $postData["utm_campaign"] ?? ($postData["campaign"] ?? ""),
            "course"            => isset($postData["course_id"])? getErpCourseCode($postData["course_id"])->course_erp_code: "Not Decided Yet",
            "city"              => $postData["city"] ?? "",
            "center"            => isset($postData["center"]) ? $postData["center"] : "",
            "date_of_birth"     => $postData["date_of_birth"] ?? "",
            "guardian_name"     => $postData["guardian_name"] ?? ($postData["father_name"] ?? ""),
            "guardian_mobile"   => $postData["guardian_mobile"] ?? ($postData["parent_mobile_number"] ?? ($postData["alternate_mobile_number"] ?? "")),
            "student_address"   => $postData["student_address"] ?? ($postData["address"] ?? ($postData["center"] ?? "")),
            "keyword"           => $postData["utm_term"] ?? ($postData["keyword"] ?? ""),
            "page_url"          => $postData["source_url"] ?? ($postData["page_url"] ?? ""),
            "adgroup_id"        => $postData["utm_adgroup"] ?? ($postData["adgroup_id"] ?? ""),
            "ad_id"             => $postData["ad_id"] ?? ($postData["utm_content"] ?? ""),
            "creative"          => $postData["utm_creative"] ?? ($postData["creative"] ?? ""),
            "gclid"             => $postData["gclid"] ?? "",
            "fbclid"            => $postData["fbclid"] ?? "",
            "pincode"           => $postData["pincode"] ?? "",
        ];
        $headers = [
            "Content-Type: application/json",
            "access-key: ak_417144ad2a0e8c90ae4577f4",
            "secret-key: sk__VQMOKp1CE3tdzbUBQViIpT4H6-HOhTXnJNuSsgS",
        ];
        return curl_post_function($url, $apiData, $headers);
    }

    public function b2bLeadCaptureToExtraage($postData)
    {
        $url = "https://prodivrapi.extraaedge.com/api/WebHook/addLead";
        $data = [
            "AuthToken" => "ICA-IDCMEXPANSION-22-09-2021",
            "Source" => "ica-idcmexpansion",
            "Course" => "CIA",
            "FirstName" => $postData["firstname"],
            "LastName" => $postData["lastname"],
            "Email" => $postData["email"],
            "MobileNumber" => $postData["mobile"],
            "Country" => "India",
            "Location" => $postData["state"],
            "City" => $postData["city"],
            "Field15" => $postData["occupation"],
            "Field6" => $postData["invest"],
            "LeadType" => "DM",
            "LeadSource" => $postData["utm_source"],
            "LeadName" => $postData["utm_campaign"],
            "Textb10" => $postData["utm_creative"],
            "textb9" => isset($postData["utm_adset"]) ? $postData["utm_adset"] : "",
            "Textb8" => isset($postData["source_url"]) ? $postData["source_url"] : "",
        ];
        return curl_post_function($url, $data);
    }

    public function b2bLeadCaptureToAgnyx($postData)
    {
        $url = "https://agnyx-crm.dm-teamlead.workers.dev/api/crm/lead/v1/create";
        $apiData = [
            "name"              => $postData["name"],
            "email"             => $postData["email"],
            "country_dial_code" => "+91",
            "mobile"            => $postData["mobile"],
            "source"            => $postData["utm_source"],
            "lcm"               => $postData["lead_type"],
            "campaign"          => $postData["utm_campaign"],
            "occupation"        => $postData["occupation"],
            "state"             => $postData["state"],
            "keyword"           => $postData["utm_term"],
            "page_url"          => $postData["source_url"],
            "adgroup_id"        => $postData["utm_adgroup"],
            "creative"          => $postData["utm_creative"],
            "pincode"           => $postData["pincode"],
        ];
        $headers = [
            "Content-Type: application/json",
            "access-key: ak_417144ad2a0e8c90ae4577f4",
            "secret-key: sk__VQMOKp1CE3tdzbUBQViIpT4H6-HOhTXnJNuSsgS",
        ];
        return curl_post_function($url, $apiData, $headers);
    }

    function cognoai_api_calling($postData)
    {
        //Bareer Token : eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX25hbWUiOiJwcm9sb3kuZ2hvc2hAaWNhZ3JvdXAuaW4iLCJleHBpcmVzX2FmdGVyIjoiMjAyNS0xMi0wOCAxMzoyODo1MiJ9.jE-nyIWB3FmUsDtdK4i0dELsfTylaYSuPtpSfmBKkVA
        $whatsappArray = [
            "campaign_name" => $postData["whatsapp_campaign_name"],
            "batch_name" => $postData["whatsapp_batch_name"],
            "template_name" => $postData["whatsapp_template_name"],
            "language_code" => "English (en)",
            "auto_delete_invalid_number" => false,
            "opt_type" => "1",
            "whatsapp_bsp" => "6",
            "channel_id" => "1",
            "client_data" => [
                [
                    "phone_number" => "+91" . $postData["mobile"],
                    "name" => $postData["name"]
                ]
            ]
        ];
        $headers = array(
            "Accept: application/json",
            "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX25hbWUiOiJwcm9sb3kuZ2hvc2hAaWNhZ3JvdXAuaW4iLCJleHBpcmVzX2FmdGVyIjoiMjAyNS0xMi0wOCAxNjo0OTo0MCJ9.zoN-wdkJD9Yu0Q5GM22BH43L6pVlBLxU_M3PZkVsZMo",
            "Content-Type: application/json",
        );

        $url = "https://app.cognocart.com/campaign/external/push-campaign/";
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($whatsappArray));
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($curl);

        curl_close($curl);
        return true;
    }

    public function captureLeadToDB($postData)
    {
        try {
            $data = [
                "role" => $postData["role"],
                "name" => $postData["name"],
                "email" => $postData["email"],
                "mobile" => $postData["mobile"],
                "center" => isset($postData["center"]) ? $postData["center"] : "",
                "city" => isset($postData["city"]) ? $postData["city"] : "",
                "pincode" => isset($postData["pincode"]) ? $postData["pincode"] : "",
                "latitude" => isset($_COOKIE["lat"]) ? $_COOKIE["lat"] : "",
                "longitude" => isset($_COOKIE["lng"]) ? $_COOKIE["lat"] : "",
                "LeadType" => $postData["lead_type"],
                "utm_source" => $postData["utm_source"],
                "utm_campaign" => $postData["utm_campaign"],
                "utm_term" => $postData["utm_term"],
                "utm_device" => $postData["utm_device"],
                "utm_creative" => $postData["utm_creative"],
                "source_url" => $postData["source_url"],
                "otp_status" => "0",
                "crm_status" => "0",
                "mail_status" => "0",
            ];
            $lead = Lead::create($data);
            return $lead;
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e, $this->_statusOK);
        }
    }

    public function thankyouNotication($postData)
    {
        try {

            $url = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=false&from=ICAEDU&to=" . $postData["mobile"] . "&text=Hi+" . $postData["name"] . "%2C+Thank+you+for+your+interest+in+our+career+programs.+We+have+received+your+details+and+will+be+in+touch+soon.+Thanks+%26+Regards%2C+ICA+Edu+Skills&dltContentId=1207173139255553618&dltPrincipalEntityId=1201159245568554682";

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            $headers = array(
                "Accept: */*",
            );
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $response = curl_exec($curl);

            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    public function thankyouFranchiseNotication($postData)
    {
        try {


            $url = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=true&from=ICAEDU&to=" . $postData["mobile"] . "&text=Hi+" . $postData["firstname"] . "%2C+Thank+you+for+your+interest+in+the+ICA+Edu+Skills+franchise.+We%27ve+received+your+details+and+will+contact+you+soon.+Thanks%2C+ICA+Edu+Skills&dltContentId=1207173147344533021&dltPrincipalEntityId=1201159245568554682";

            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

            $headers = array(
                "Accept: */*",
            );
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            //for debug only!
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

            $response = curl_exec($curl);


            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }
}