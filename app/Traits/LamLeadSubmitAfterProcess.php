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
trait LamLeadSubmitAfterProcess
{
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function sendJobFairEmailNotification($postData)
    {
        try {
            $center = Center::where('name',$postData['center'])->first();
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
            
        }
    }

    public function leadCaptureToExtraageRawList($postData)
    {
        $apiData = [
            "AuthToken" => "ICA-06-12-2017",
            "Source" => "ica",
            "ReasonCode"=>"Raw-New Added",
            "EESourceId"=>"23",
            "FirstName" => $postData["firstname"],
            "LastName" => $postData["lastname"],
            "Email" => $postData["email"],
            "MobileNumber" => $postData["mobile"],
            "Center" => isset($postData["city"]) ? $postData["city"] : "",
            "Location" => isset($postData["center"]) ? $postData["center"]:"",
            "Pincode" => isset($postData["pincode"])? $postData["pincode"]: "",
            "LeadType" => $postData["lead_type"],
            "LeadSource" => $postData["utm_source"],
            "LeadName" => $postData["utm_campaign"],
            "Entity4" => isset($postData["course_id"])? getErpCourseCode($postData["course_id"])->course_erp_code: "Not Decided Yet",
            "EducationalQualification" => $postData["source_url"],
            "Textb1" => $postData["utm_term"],
            "Field3" => $postData["utm_device"],
            "Textb2" => $postData["utm_adgroup"],
            "Textb3" => $postData["utm_content"],
            "Textb10" => $postData["utm_creative"],
            "BatchApplied" => isset($postData["qualification"])? $postData["qualification"]: "",
            "Textb4" => isset($postData["institute"])? $postData["institute"]: "",
            "Remarks" => '',
        ];

        if(isset($postData["institute"]) && $postData["institute"] == "Other" ) {
            $apiData['Textb4'] = $postData['institute'].':'.$postData["other_institute"];
        }
        if(isset($postData["experience"])){
            $apiData['Remarks'] = $apiData['Remarks'].' Experience: '.$postData["experience"].' | ';
        }
        if(isset($postData["experience"]) && $postData["experience"] == "Other" ) {
            $apiData['Experience'] = " ".$apiData['Remarks'].'-'.$postData["other_experience"];
        }
        if(isset($postData["date_of_birth"])) {
            $apiData['Remarks'] = $apiData['Remarks'].'DOB: '.$postData['date_of_birth'].' | ';
        }
        if(isset($postData["alternate_mobile_number"])) {
            $apiData['Remarks'] = $apiData['Remarks'].'Alternate Mobile Number: '.$postData['alternate_mobile_number'].' | ';
        }
        if(isset($postData["occupation"])){
            $apiData['Remarks'] = $apiData['Remarks'].' Occupation: '.$postData["occupation"].' | ';
        }
        if(isset($postData["career_option"])){
            $apiData['Remarks'] = $apiData['Remarks'].' Career: '.$postData["career_option"];
        }
        if(isset($postData["career_option"]) && $postData["career_option"] == "Other"){
            $apiData['Remarks'] = " ".$apiData['Remarks'].' -'.$postData["other_career_option"].' | ';
        }
        if(isset($postData["year_of_study"])){
            $apiData['Remarks'] = $apiData['Remarks'].' Year of Study: '.$postData["year_of_study"].' | ';
        }
        if(isset($postData["semester"])){
            $apiData['Remarks'] = $apiData['Remarks'].' Semester: '.$postData["semester"].' | ';
        }
        if(isset($postData["session"])){
            $apiData['Remarks'] = $apiData['Remarks'].' Session:'.$postData["session"].' | ';
        }
        if(isset($postData["interested_in"])){
            $apiData['Remarks'] = $apiData['Remarks'].' Interested In:'.$postData["interested_in"].' | ';
        }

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

    public function leadCaptureToAgnyxRawList($postData) {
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
            "center"            => isset($postData["center"]) ? $postData["center"]:"",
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
            "module"            => "raw",
            "notes" => '',
        ];
        if(isset($postData["experience"])){
            $apiData['notes'] = $apiData['notes'].' Experience: '.$postData["experience"].' | ';
        }
        if(isset($postData["experience"]) && $postData["experience"] == "Other" ) {
            $apiData['Experience'] = " ".$apiData['notes'].'-'.$postData["other_experience"];
        }
        if(isset($postData["date_of_birth"])) {
            $apiData['notes'] = $apiData['notes'].'DOB: '.$postData['date_of_birth'].' | ';
        }
        if(isset($postData["alternate_mobile_number"])) {
            $apiData['notes'] = $apiData['notes'].'Alternate Mobile Number: '.$postData['alternate_mobile_number'].' | ';
        }
        if(isset($postData["occupation"])){
            $apiData['notes'] = $apiData['notes'].' Occupation: '.$postData["occupation"].' | ';
        }
        if(isset($postData["career_option"])){
            $apiData['notes'] = $apiData['notes'].' Career: '.$postData["career_option"];
        }
        if(isset($postData["career_option"]) && $postData["career_option"] == "Other"){
            $apiData['notes'] = " ".$apiData['notes'].' -'.$postData["other_career_option"].' | ';
        }
        if(isset($postData["year_of_study"])){
            $apiData['notes'] = $apiData['notes'].' Year of Study: '.$postData["year_of_study"].' | ';
        }
        if(isset($postData["semester"])){
            $apiData['notes'] = $apiData['notes'].' Semester: '.$postData["semester"].' | ';
        }
        if(isset($postData["session"])){
            $apiData['notes'] = $apiData['notes'].' Session:'.$postData["session"].' | ';
        }
        if(isset($postData["interested_in"])){
            $apiData['notes'] = $apiData['notes'].' Interested In:'.$postData["interested_in"].' | ';
        }

        $headers = [
            "Content-Type: application/json",
            "access-key: ak_417144ad2a0e8c90ae4577f4",
            "secret-key: sk__VQMOKp1CE3tdzbUBQViIpT4H6-HOhTXnJNuSsgS",
        ];
        return curl_post_function($url, $apiData, $headers);
    }

    function cognoai_api_calling($postData) {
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
            "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX25hbWUiOiJwcm9sb3kuZ2hvc2hAaWNhZ3JvdXAuaW4iLCJleHBpcmVzX2FmdGVyIjoiMjAyNi0wMi0yMCAxMzowMzowNyJ9.IQjicK9QAN2HMXYnxf55NKJQFipthlDZCIDEywSH4o8",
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
        dd($response);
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
                "center" => isset($postData["center"])? $postData["center"]: "",
                "city" => isset($postData["city"])? $postData["city"]: "",
                "pincode" => isset($postData["pincode"])? $postData["pincode"]: "",
                "latitude" => isset($_COOKIE["lat"]) ? $_COOKIE["lat"] : "",
                "longitude" => isset($_COOKIE["lng"]) ? $_COOKIE["lat"] : "",
                "utm_source" => $postData["utm_source"],
                "utm_campaign" => $postData["utm_campaign"],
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

    public function thankyouNotication($postData){
        try {
            
            $url = "https://api.st-messaging.com/fe/api/v1/send?username=icaedu1.trans&password=Password@123&unicode=false&from=ICAEDU&to=".$postData["mobile"]."&text=Hi+".$postData["name"]."%2C+Thank+you+for+your+interest+in+our+career+programs.+We+have+received+your+details+and+will+be+in+touch+soon.+Thanks+%26+Regards%2C+ICA+Edu+Skills&dltContentId=1207173139255553618&dltPrincipalEntityId=1201159245568554682"; 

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

            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }
}