<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\DynamicForm;
use App\Models\DynamicFormField;
use Illuminate\Support\Facades\DB;

class DynamicFormController extends Controller
{
    public function index()
    {
        $forms = DynamicForm::orderBy('id', 'desc')->get();
        return view('administrator.dynamic-forms.index', compact('forms'));
    }

    public function add()
    {
        return view('administrator.dynamic-forms.add');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'post_method' => 'required|in:GET,POST',
        ]);

        DB::beginTransaction();
        try {
            $form = DynamicForm::create([
                'name' => $request->name,
                'post_method' => $request->post_method,
                'action_route' => $request->action_route,
                'custom_label' => $request->custom_label,
                'multi_line_quote' => $request->multi_line_quote,
                'button_type' => $request->button_type ?? 'submit',
                'button_label' => $request->button_label ?? 'Submit',
                'email_options' => $request->email_to ? [
                    'to' => $request->email_to,
                    'subject' => $request->email_subject,
                    'body' => $request->email_body
                ] : ($request->email_options ? (is_array($request->email_options) ? $request->email_options : json_decode($request->email_options, true)) : null),
                'redirect_url' => $request->redirect_url,
                'webhook_url' => $request->webhook_url,
                'include_file' => $request->include_file,
                'status' => $request->status ?? 1,
            ]);

            if ($request->has('fields')) {
                foreach ($request->fields as $index => $field) {
                    DynamicFormField::create([
                        'dynamic_form_id' => $form->id,
                        'name' => $field['name'],
                        'type' => $field['type'] ?? 'text',
                        'label' => $field['label'] ?? null,
                        'placeholder' => $field['placeholder'] ?? null,
                        'default_value' => $field['default_value'] ?? null,
                        'options_json' => isset($field['options']) ? (is_string($field['options']) ? json_decode($field['options'], true) : $field['options']) : null,
                        'is_required' => isset($field['is_required']) && $field['is_required'] ? 1 : 0,
                        'sort_order' => $index,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin-dynamic-forms')->with('message', 'Form created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating form: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $form = DynamicForm::with('fields')->findOrFail($id);
        return view('administrator.dynamic-forms.add', compact('form'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'post_method' => 'required|in:GET,POST',
        ]);

        DB::beginTransaction();
        try {
            $form = DynamicForm::findOrFail($id);
            $form->update([
                'name' => $request->name,
                'post_method' => $request->post_method,
                'action_route' => $request->action_route,
                'custom_label' => $request->custom_label,
                'multi_line_quote' => $request->multi_line_quote,
                'button_type' => $request->button_type ?? 'submit',
                'button_label' => $request->button_label ?? 'Submit',
                'email_options' => $request->email_to ? [
                    'to' => $request->email_to,
                    'subject' => $request->email_subject,
                    'body' => $request->email_body
                ] : ($request->email_options ? (is_array($request->email_options) ? $request->email_options : json_decode($request->email_options, true)) : null),
                'redirect_url' => $request->redirect_url,
                'webhook_url' => $request->webhook_url,
                'include_file' => $request->include_file,
                'status' => $request->status ?? 1,
            ]);

            // Clear old fields and recreate them to simplify sorting/updating
            $form->fields()->delete();

            if ($request->has('fields')) {
                foreach ($request->fields as $index => $field) {
                    DynamicFormField::create([
                        'dynamic_form_id' => $form->id,
                        'name' => $field['name'],
                        'type' => $field['type'] ?? 'text',
                        'label' => $field['label'] ?? null,
                        'placeholder' => $field['placeholder'] ?? null,
                        'default_value' => $field['default_value'] ?? null,
                        'options_json' => isset($field['options']) ? (is_string($field['options']) ? json_decode($field['options'], true) : $field['options']) : null,
                        'is_required' => isset($field['is_required']) && $field['is_required'] ? 1 : 0,
                        'sort_order' => $index,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin-dynamic-forms')->with('message', 'Form updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating form: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $form = DynamicForm::findOrFail($id);
        $form->delete();
        return redirect()->route('admin-dynamic-forms')->with('message', 'Form deleted successfully!');
    }
}
