<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Center;
use App\Models\Course;
use App\Models\Enquiry;
use App\Traits\AfterEnquiryLeadSubmit;

class StudentController extends Controller
{
    use AfterEnquiryLeadSubmit;

    public function index($center,$step = null)
    {
        $enquiry_id = (request()->has('enquiry_id'))?base64_decode(request()->get('enquiry_id')):null;
        $centerModel = Center::where('code', $center)->firstOrFail();
        if ($centerModel->enquiry_form_status != "1") {
            abort(403);
        }
        $lead_owner = $centerModel->email;
        $enq = null;
        if ($enquiry_id != null) {
            $enq = Enquiry::findOrFail($enquiry_id);
            if ($enq->date_of_passing) {
                $date_of_passing = explode(",",$enq->date_of_passing);
                $enq->date_of_passing = $date_of_passing;
            }
            if ($enq->professional_course_status) {
                $enq->professional_course_status = explode(",",$enq->professional_course_status);
            }
            if($enq->preferred_training_days) {
                $enq->preferred_training_days = explode(',',$enq->preferred_training_days);
            }
            if($enq->preferred_training_time) {
                $enq->preferred_training_time = explode(',',$enq->preferred_training_time);
            }

        }

        return view('student.student-enquiry-form',compact('step','center','lead_owner','enq','enquiry_id'));
    }

    public function enquiryFormSubmit(Request $request)
    {
        try {
            $postData = $request->all();
            $validatedData = $request->validate([
                "center_id" => "required",
            ]);

            $step = ($postData['step'] != '')?$postData['step'] += 1:"1";
            if(isset($postData['preferred_career_field'])) {
                $postData['preferred_career_field'] = implode(',',$postData['preferred_career_field']);
            }
            if (isset($postData['date_of_passing'])) {
                $postData['date_of_passing'] = $postData['date_of_passing']['year'];
            }

            if(isset($postData['professional_course_status'])) {
                $postData['professional_course_status'] = implode(',',$postData['professional_course_status']);
            }
            
            if(isset($postData['job_role'])) {
                $job_role = '';
                foreach ($postData['job_role'] as $key => $value) {
                    $job_role .= 'Job Role: '.$value['name'].',Year: '.$value['time'].' | ';
                }
                $postData['job_role'] = $job_role;
            }

            if(isset($postData['preferred_training_days'])) {
                $postData['preferred_training_days'] = implode(',',$postData['preferred_training_days']);
            }

            if(isset($postData['preferred_training_time'])) {
                $postData['preferred_training_time'] = implode(',',$postData['preferred_training_time']);
            }

            if (isset($postData['guardian_identity'])) {
                if ($postData['guardian_identity'] === 'Mother') {
                    if (isset($postData['guardian_name'])) {
                        $postData['mother_name'] = $postData['guardian_name'];
                    }
                    if (isset($postData['guardian_occupation'])) {
                        $postData['mother_occupation'] = $postData['guardian_occupation'];
                    }
                    if (isset($postData['other_guardian_occupation'])) {
                        $postData['other_mother_occupation'] = $postData['other_guardian_occupation'];
                    }
                } else {
                    if (isset($postData['guardian_name'])) {
                        $postData['father_name'] = $postData['guardian_name'];
                    }
                    if (isset($postData['guardian_occupation'])) {
                        $postData['father_occupation'] = $postData['guardian_occupation'];
                    }
                    if (isset($postData['other_guardian_occupation'])) {
                        $postData['other_father_occupation'] = $postData['other_guardian_occupation'];
                    }
                }
            }

            if($postData['enquiry'] <= 0){
                $enq = Enquiry::create($postData);
            } else {
                $enq = Enquiry::findOrFail($postData['enquiry']);
                $enq->update($postData);
            }
            if ($step <= 5) {
                return redirect()->route('student-enquiry-form-with-slug', ['center' => $postData['center_id'],$step,'enquiry_id'=>base64_encode($enq->id)]);
            } else {
                $center = Center::select('name','email')->where("code",$enq->center_id)->first();
                if($enq->response_log != null) {
                    return redirect()->back()->withErrors('This Record is Already Exists in ERP');
                }

                $this->submitEnquiryToErp($enq, $center);
                $this->submitEnquiryToAgnyx($enq, $center);
                return redirect("/walkin-form-thank-you");
            }
            
        } catch (\Illuminate\Database\QueryException $e) {
            var_dump($e);
        }
    }

    public function test($center,$step = null)
    {
        $enquiry_id = (request()->has('enquiry_id'))?base64_decode(request()->get('enquiry_id')):null;
        $lead_owner = Center::where('code', $center)->firstOrFail()->email;
        $enq = null;
        if ($enquiry_id != null) {
            $enq = Enquiry::findOrFail($enquiry_id);
            if ($enq->date_of_passing) {
                $date_of_passing = explode(",",$enq->date_of_passing);
                $enq->date_of_passing = $date_of_passing;
            }
            if ($enq->professional_course_status) {
                $enq->professional_course_status = explode(",",$enq->professional_course_status);
            }
            if($enq->preferred_training_days) {
                $enq->preferred_training_days = explode(',',$enq->preferred_training_days);
            }
            if($enq->preferred_training_time) {
                $enq->preferred_training_time = explode(',',$enq->preferred_training_time);
            }

        }

        return view('student.student-enquiry-form',compact('step','center','lead_owner','enq','enquiry_id'));
    }


}
