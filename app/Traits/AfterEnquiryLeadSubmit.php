<?php

namespace App\Traits;

use App\Models\Center;
use App\Models\Enquiry;

trait AfterEnquiryLeadSubmit
{
    public function submitEnquiryToErp(Enquiry $enq, ?Center $center = null)
    {
        if (!$center) {
            $center = Center::select('name', 'email')->where('code', $enq->center_id)->first();
        }

        $data = [
            'centername'                       => $center->name ?? '',
            'centercode'                       => $enq->center_id,
            'LeadOwner'                        => $center->email ?? $enq->lead_owner,
            'PurposeOfInquiry'                 => $enq->purpose_of_enquiry,
            'DailyTimeSpent'                   => $enq->daily_time_spend,
            'JobAspiration'                    => $enq->job_aspiration,
            'ExpectedJoiningTimeline'          => $enq->expected_joining_timeline,
            'PreferredCareerField'             => $enq->preferred_career_field,
            'HighestQualification'             => $enq->highest_qualification,
            'CollegeName'                      => $enq->college,
            'DateOfPassing'                    => $enq->date_of_passing,
            'CurrentEducationStatus'           => $enq->current_education_status,
            'CurrentSemesterTimings'           => 'Semister: ' . $enq->current_semester . ' Shift: ' . $enq->current_shift,
            'ProfessionalCourseStatus'         => $enq->professional_course_status . ',' . $enq->other_professional_course_status,
            'PreferredTrainingLanguage'        => $enq->preferred_training_language,
            'IsJobRole'                        => $enq->is_job_role,
            'JobRole'                          => $enq->job_role,
            'FullName'                         => $enq->full_name,
            'EmailAddress'                     => $enq->email_address,
            'MobileNumber'                     => $enq->mobile_number,
            'WhatsappNumber'                   => $enq->whatsapp_number,
            'DateOfBirth'                      => $enq->date_of_birth ? date('d/m/Y', strtotime($enq->date_of_birth)) : '',
            'Address'                          => $enq->address,
            'State'                            => $enq->state,
            'City'                             => $enq->city,
            'Pincode'                          => $enq->pincode,
            'GuardianIdentity'                 => $enq->guardian_identity,
            'FatherName'                       => $enq->father_name,
            'FatherOccupation'                 => $enq->father_occupation . ' ' . $enq->other_father_occupation,
            'MotherName'                       => $enq->mother_name,
            'MotherOccupation'                 => $enq->mother_occupation . ' ' . $enq->other_mother_occupation,
            'ParentMobileNumber'               => $enq->parent_mobile_number,
            'AdditionalGuardianDetails'        => $enq->additional_guardian_details,
            'ExpectedStartingSalary'           => $enq->expected_starting_salary,
            'ExpectedMonthlySalaryAfter5Years' => $enq->expected_monthly_salary_after_5_years,
            'PreferredJobLocation'             => $enq->preferred_job_location,
            'PreferredTrainingDays'            => $enq->preferred_training_days,
            'PreferredTrainingTime'            => $enq->preferred_training_time,
            'PinkFormSource'                   => $enq->pink_form_source,
            'PreviousComputerKnowledge'        => $enq->previous_computer_knowledge,
        ];

        $url = 'https://new.icaerp.com/api/online/SavePinkForm';
        $headers = [
            'Content-Type: application/json',
        ];

        $resp = curl_post_function($url, $data, $headers);
        $enq->update([
            'response_log' => is_array($resp) || is_object($resp) ? json_encode($resp) : $resp,
        ]);

        return $resp;
    }

    public function submitEnquiryToAgnyx(Enquiry $enq, ?Center $center = null){
        $url = "https://agnyx-crm.dm-teamlead.workers.dev/api/crm/lead/v1/pinkForm";
        $headers = [
            "Content-Type: application/json",
            "access-key: ak_417144ad2a0e8c90ae4577f4",
            "secret-key: sk__VQMOKp1CE3tdzbUBQViIpT4H6-HOhTXnJNuSsgS",
        ];
        
        if (!$center) {
            $center = Center::select('name', 'email')->where('code', $enq->center_id)->first();
        }

        $enquiryData = [
            "name"  => $enq->full_name,
            "email" => $enq->email_address,
            "mobile" => $enq->mobile_number,
            "city" => $enq->city,
            "center_id" => $enq->center_id,
            "lead_owner" => $enq->lead_owner,
            "purpose_of_enquiry" => $enq->purpose_of_enquiry,
            "daily_time_spend" => $enq->daily_time_spend,
            "job_aspiration" => $enq->job_aspiration,
            "expected_joining_timeline" => $enq->expected_joining_timeline,
            "preferred_career_field" => $enq->preferred_career_field,
            "highest_qualification" => $enq->highest_qualification,
            "college" => $enq->college,
            "date_of_passing" => $enq->date_of_passing,
            "current_education_status" => $enq->current_education_status,
            "current_semester" => $enq->current_semester,
            "current_shift" => $enq->current_shift,
            "professional_course_status" => $enq->professional_course_status,
            "other_professional_course_status" => $enq->other_professional_course_status,
            "preferred_training_language" => $enq->preferred_training_language,
            "is_job_role" => $enq->is_job_role,
            "job_role" => $enq->job_role,
            "whatsapp_number" => $enq->whatsapp_number,
            "date_of_birth" => $enq->date_of_birth,
            "address" => $enq->address,
            "state" => $enq->state,
            "pincode" => $enq->pincode,
            "guardian_identity" => $enq->guardian_identity,
            "additional_guardian_details" => $enq->additional_guardian_details,
            "father_name" => $enq->father_name,
            "father_occupation" => $enq->father_occupation,
            "other_father_occupation" => $enq->other_father_occupation,
            "mother_name" => $enq->mother_name,
            "mother_occupation" => $enq->mother_occupation,
            "other_mother_occupation" => $enq->other_mother_occupation,
            "parent_mobile_number" => $enq->parent_mobile_number,
            "expected_starting_salary" => $enq->expected_starting_salary,
            "expected_monthly_salary_after_5_years" => $enq->expected_monthly_salary_after_5_years,
            "preferred_job_location" => $enq->preferred_job_location,
            "preferred_training_days" => $enq->preferred_training_days,
            "preferred_training_time" => $enq->preferred_training_time,
            "pink_form_source" => $enq->pink_form_source,
            "campaign" => "Pink Form Enquiry",
            "previous_computer_knowledge" => $enq->previous_computer_knowledge,
        ];
        return $resp = curl_post_function($url, $enquiryData, $headers);
    }

    public function mapEnquiryToLeadPayload(Enquiry $enq, ?Center $center = null): array
    {
        if (!$center && !empty($enq->center_id)) {
            $center = Center::select('name', 'email')->where('code', $enq->center_id)->first();
        }

        $guardianName = match ($enq->guardian_identity) {
            'Mother' => $enq->mother_name,
            'Other'  => $enq->additional_guardian_details,
            default  => $enq->father_name,
        };

        return [
            'name'                 => $enq->full_name ?? '',
            'email'                => $enq->email_address ?? '',
            'mobile'               => $enq->mobile_number ?? '',
            'center'               => $center->name ?? '',
            'city'                 => $enq->city ?? '',
            'pincode'              => $enq->pincode ?? '',
            'date_of_birth'        => $enq->date_of_birth ?? '',
            'guardian_name'        => $guardianName ?: ($enq->father_name ?: ($enq->mother_name ?? '')),
            'guardian_mobile'      => $enq->parent_mobile_number ?? '',
            'student_address'      => $enq->address ?? '',
            'source'               => $enq->pink_form_source ?? 'Walkin_Form',
            'lcm'                  => $enq->purpose_of_enquiry ?? 'Walkin',
        ];
    }
}
