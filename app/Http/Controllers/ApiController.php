<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\App;
use App\Models\State;
use App\Models\City;
use App\Models\Center;
use Illuminate\Http\Request;
use App\Models\FranchiseLead;
use App\Traits\LeadSubmitAfterProcess;
use App\Models\Enquiry;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    use LeadSubmitAfterProcess;
    public $_statusOK = 200;
    public $_statusErr = 500;

    public function primaryMenu()
    {
        $primaryMenu = App::make('primaryMenu');
        return response()->json($primaryMenu, $this->_statusOK);
    }

    public function footerMenu()
    {
        $footerMenu = App::make('footerMenu');
        return response()->json($footerMenu, $this->_statusOK);
    }

    public function courses()
    {
        $courses = App::make('courses');
        return response()->json($courses, $this->_statusOK);
    }

    public function centers()
    {
        $centers = Center::select('name','code','slug','status')->get();
        return response()->json($centers, $this->_statusOK);
    }

    public function setting($key)
    {
        $setting = get_theme_setting($key);
        return response()->json($setting, $this->_statusOK);
    }

    public function states()
    {
        $states = State::select("name")->orderBy('name', 'asc')->get();
        return response()->json($states, $this->_statusOK);
    }

    public function cities($state)
    {
        $cities = getCitiesByStateName($state);
        return response()->json($cities, $this->_statusOK);
    }

    public function insertFranchiseLead(Request $request)
    {
        try {
            $postData = $request->all();
            $request->validate(
                [
                    'name' => ['required', 'regex:/^[A-Za-z]+(?:\s[A-Za-z]+){1,3}$/'],
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                    'email' => ['required', 'email:rfc,dns'],
                    'pincode' => ['required', 'max:6', 'digits:6'],
                    'occupation' => ['required'],
                ],
                [
                    'name' => 'Enter your full name properly',
                    'mobile' => 'Enter your valid mobile number.',
                    'email' => 'Enter your valid Email.',
                    'pincode' => 'Enter valid area pincode.',
                    'occupation' => 'Enter your occupation.',
                ]
            );
            $pincode = DB::table("pincodes")
                ->leftjoin("cities", "pincodes.city_id", "=", "cities.id")
                ->select("cities.name as city")
                ->where("pincodes.name", $postData["pincode"])
                ->inRandomOrder()
                ->first();
            $postData["city"] = $pincode ? $pincode->city : "";
            $lead = FranchiseLead::create($postData);
            return response()->json($lead, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e->getMessage(), $this->_statusOK);
        }
    }

    public function sendOtp(Request $request)
    {
        try {
            $postData = $request->all();
            $request->validate(
                [
                    'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                ],
                [
                    'mobile' => 'Enter your valid mobile number.',
                ]
            );
            $otpResult = send_mobile_otp($postData['mobile']);
            return response()->json($otpResult, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e->getMessage(), $this->_statusOK);
        }
    }

    public function franchiseLeadCaptureToCrm($lead_id)
    {
        try {
            $lead = FranchiseLead::where('uuid', $lead_id)->first();
            if (empty($lead)) {
                return response()->json("Lead not found", $this->_statusErr);
            }
            $name = explode(' ', $lead->name);
            $lead['firstname'] = current($name);
            $lead['lastname'] = end($name);
            $crmResponse = $this->b2bLeadCaptureToExtraage($lead);
            $status = $crmResponse['result'];
            $update_record = [
                'otp_status' => "1",
                'crm_response' => $crmResponse,
            ];
            if ($status == "Success") {
                $update_record['crm_status'] = "1";
            }
            $agnyx = $this->b2bLeadCaptureToAgnyx($lead);
            $update_record['agnyx_status'] = ($agnyx['status'] == true) ? "1" : "0";
            $update_record['agnyx_response'] = $agnyx;
            FranchiseLead::where('uuid', $lead_id)->update($update_record);
            return response()->json($status, $this->_statusOK);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json($e->getMessage(), $this->_statusErr);
        }
    }

    public function getWalkinLeads(Request $request)
    {
        try {
            $postData = $request->all();
            $enquiry = Enquiry::getWalkinLeads($postData);
            return response()->json($enquiry, $this->_statusOK);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], $this->_statusErr ?? 500);
        }
    }
}