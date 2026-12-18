<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DynamicForm;
use App\Models\DynamicFormSubmission;
use App\Events\DynamicFormSubmitted;
use App\Mail\DynamicFormEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class DynamicFormSubmitController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'dynamic_form_id' => 'required|exists:dynamic_forms,id',
        ]);

        $form = DynamicForm::with('fields')->where('status', 1)->findOrFail($request->dynamic_form_id);

        $rules = [];
        foreach ($form->fields as $field) {
            $rule = [];
            if ($field->is_required) {
                $rule[] = 'required';
            } else {
                $rule[] = 'nullable';
            }

            if ($field->type == 'email') {
                $rule[] = 'email';
            } elseif ($field->type == 'number') {
                $rule[] = 'numeric';
            }

            $rules[$field->name] = $rule;
        }

        $validatedData = $request->validate($rules);

        // Save submission
        $submission = DynamicFormSubmission::create([
            'dynamic_form_id' => $form->id,
            'submitted_data' => $validatedData,
        ]);

        // Send Email if configured
        if (!empty($form->email_options) && isset($form->email_options['to'], $form->email_options['subject'], $form->email_options['body'])) {
            $emailBody = $form->email_options['body'];
            
            // Replace variables like {name}, {email} in body
            foreach ($validatedData as $key => $value) {
                $valStr = is_array($value) ? implode(', ', $value) : (string)$value;
                $emailBody = str_replace('{' . $key . '}', $valStr, $emailBody);
            }
            
            $subject = $form->email_options['subject'];
            foreach ($validatedData as $key => $value) {
                $valStr = is_array($value) ? implode(', ', $value) : (string)$value;
                $subject = str_replace('{' . $key . '}', $valStr, $subject);
            }

            try {
                Mail::to($form->email_options['to'])->send(new DynamicFormEmail($subject, $emailBody));
            } catch (\Exception $e) {
                \Log::error('Dynamic Form Email Error: ' . $e->getMessage());
            }
        }

        // Fire Event for custom logic
        event(new DynamicFormSubmitted($submission));

        // Trigger Webhook if configured
        if (!empty($form->webhook_url)) {
            try {
                Http::post($form->webhook_url, $validatedData);
            } catch (\Exception $e) {
                \Log::error('Dynamic Form Webhook Error: ' . $e->getMessage());
            }
        }

        // Redirect logic
        if (!empty($form->redirect_url)) {
            return redirect($form->redirect_url)->with('success', 'Form submitted successfully!');
        }

        return back()->with('success', 'Form submitted successfully!');
    }
}
