@extends('administrator.layouts.admin')
@section('content')
    <div class="col-12">
        <div class="card mb-4">
            <h5 class="card-header">{{ isset($form) ? 'Edit Dynamic Form' : 'Add Dynamic Form' }}</h5>
            <div class="card-body">
                <form
                    action="{{ isset($form) ? route('admin-update-dynamic-form', $form->id) : route('admin-create-dynamic-form') }}"
                    method="POST">
                    @csrf
                    @if(isset($form))
                        @method('PUT')
                    @endif
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label for="name" class="form-label">Form Name</label>
                            <input class="form-control" type="text" id="name" name="name"
                                value="{{ isset($form) ? $form->name : old('name') }}" required />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="post_method" class="form-label">Post Method</label>
                            <select id="post_method" class="form-select" name="post_method" required>
                                <option value="POST" {{ (isset($form) && $form->post_method == 'POST') ? 'selected' : '' }}>
                                    POST</option>
                                <option value="GET" {{ (isset($form) && $form->post_method == 'GET') ? 'selected' : '' }}>GET
                                </option>
                            </select>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="action_route" class="form-label">Action Route</label>
                            <input class="form-control" type="text" id="action_route" name="action_route" value=""
                                placeholder="" />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="custom_label" class="form-label">Custom Label (Optional)</label>
                            <input class="form-control" type="text" id="custom_label" name="custom_label"
                                value="{{ isset($form) ? $form->custom_label : old('custom_label') }}" />
                        </div>
                        <div class="mb-3 col-md-12">
                            <label for="multi_line_quote" class="form-label">Multi-line Quote / Description</label>
                            <textarea class="form-control" id="multi_line_quote" name="multi_line_quote"
                                rows="3">{{ isset($form) ? $form->multi_line_quote : old('multi_line_quote') }}</textarea>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="button_type" class="form-label">Button Type</label>
                            <select id="button_type" class="form-select" name="button_type">
                                <option value="submit" {{ (isset($form) && $form->button_type == 'submit') ? 'selected' : '' }}>Submit</option>
                                <option value="button" {{ (isset($form) && $form->button_type == 'button') ? 'selected' : '' }}>Button</option>
                            </select>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="button_label" class="form-label">Button Label</label>
                            <input class="form-control" type="text" id="button_label" name="button_label"
                                value="{{ isset($form) ? $form->button_label : (old('button_label') ?? 'Submit') }}" />
                        </div>

<<<<<<< HEAD
                        <div class="mb-3 col-md-12">
                            <label for="email_options" class="form-label">Email Options (JSON)</label>
                            <textarea class="form-control" id="email_options" name="email_options" rows="3"
                                placeholder='{"to": "admin@example.com", "subject": "New Submission"}'>{{ isset($form) && $form->email_options ? json_encode($form->email_options) : old('email_options') }}</textarea>
                            <small class="text-muted">Enter valid JSON for email settings if handled generically.</small>
=======
                        <div class="mb-3 col-md-6">
                            <label for="email_to" class="form-label">Email To</label>
                            <input class="form-control" type="email" id="email_to" name="email_to"
                                value="{{ isset($form) && isset($form->email_options['to']) ? $form->email_options['to'] : old('email_to') }}" />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="email_subject" class="form-label">Email Subject</label>
                            <input class="form-control" type="text" id="email_subject" name="email_subject"
                                value="{{ isset($form) && isset($form->email_options['subject']) ? $form->email_options['subject'] : old('email_subject') }}" />
                        </div>
                        <div class="mb-3 col-md-12">
                            <label for="mceEditor" class="form-label">Email Body</label>
                            <textarea class="form-control editor" id="mceEditor"
                                name="email_body">{{ isset($form) && isset($form->email_options['body']) ? $form->email_options['body'] : old('email_body') }}</textarea>
                            <small class="text-muted">Use variables like {name} or {email} to insert form field
                                values.</small>
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="redirect_url" class="form-label">Redirect URL after submit</label>
                            <input class="form-control" type="text" id="redirect_url" name="redirect_url"
                                value="{{ isset($form) ? $form->redirect_url : old('redirect_url') }}"
                                placeholder="e.g. /thank-you" />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="webhook_url" class="form-label">Webhook URL (Optional POST request)</label>
                            <input class="form-control" type="text" id="webhook_url" name="webhook_url"
                                value="{{ isset($form) ? $form->webhook_url : old('webhook_url') }}"
                                placeholder="https://..." />
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="include_file" class="form-label">Include Additional File</label>
                            <input class="form-control" type="text" id="include_file" name="include_file"
                                value="{{ isset($form) ? $form->include_file : old('include_file') }}"
                                placeholder="e.g. common.extra-fields" />
                            <small class="text-muted">Enter the dot-notation path of a blade file to include within the form.</small>
>>>>>>> abc12e1496a366073d08df554a95958a72523d9a
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" class="form-select" name="status">
                                <option value="1" {{ (isset($form) && $form->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (isset($form) && $form->status == 0) ? 'selected' : '' }}>Deactive
                                </option>
                            </select>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Form Fields</h5>
                        <button type="button" class="btn btn-sm btn-info" id="add-field-btn">Add Field</button>
                    </div>

                    <div id="fields-container">
                        <!-- Fields will be dynamically added here -->
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Save Form</button>
                        <a href="{{ route('admin-dynamic-forms') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function () {
            let fieldIndex = 0;
            const container = $('#fields-container');

            // Initial fields if editing
            let existingFields = @json(isset($form) ? $form->fields : []);

            function renderField(field = null) {
                let isChecked = field && field.is_required ? 'checked' : '';
                let optionsValue = field && field.options_json ? JSON.stringify(field.options_json) : '';

                let html = `
<<<<<<< HEAD
                <div class="field-item card mb-3 border border-secondary" data-index="${fieldIndex}">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                        <h6 class="mb-0">Field #${fieldIndex + 1}</h6>
                        <button type="button" class="btn btn-sm btn-danger remove-field-btn">Remove</button>
                    </div>
                    <div class="card-body py-3">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <label class="form-label">Name Attribute</label>
                                <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][name]" value="${field ? field.name : ''}" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label">Type</label>
                                <select class="form-select form-select-sm field-type-select" name="fields[${fieldIndex}][type]">
                                    <option value="text" ${field && field.type == 'text' ? 'selected' : ''}>Text</option>
                                    <option value="email" ${field && field.type == 'email' ? 'selected' : ''}>Email</option>
                                    <option value="number" ${field && field.type == 'number' ? 'selected' : ''}>Number</option>
                                    <option value="textarea" ${field && field.type == 'textarea' ? 'selected' : ''}>Textarea</option>
                                    <option value="select" ${field && field.type == 'select' ? 'selected' : ''}>Select Dropdown</option>
                                    <option value="radio" ${field && field.type == 'radio' ? 'selected' : ''}>Radio</option>
                                    <option value="checkbox" ${field && field.type == 'checkbox' ? 'selected' : ''}>Checkbox</option>
                                    <option value="date" ${field && field.type == 'date' ? 'selected' : ''}>Date</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label">Label</label>
                                <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][label]" value="${field ? (field.label || '') : ''}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label">Placeholder</label>
                                <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][placeholder]" value="${field ? (field.placeholder || '') : ''}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label">Default Value</label>
                                <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][default_value]" value="${field ? (field.default_value || '') : ''}">
                            </div>
                            <div class="col-md-6 mb-2 options-container ${(!field || !['select', 'radio', 'checkbox'].includes(field.type)) ? 'd-none' : ''}">
                                <label class="form-label">Options (JSON Array)</label>
                                <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][options]" placeholder='["Option 1", "Option 2"]' value='${optionsValue}'>
                            </div>
                            <div class="col-md-3 mb-2 d-flex align-items-end pb-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="fields[${fieldIndex}][is_required]" id="req_${fieldIndex}" ${isChecked}>
                                    <label class="form-check-label" for="req_${fieldIndex}"> Required Field </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
=======
                    <div class="field-item card mb-3 border border-secondary" data-index="${fieldIndex}">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                            <h6 class="mb-0">Field #${fieldIndex + 1}</h6>
                            <button type="button" class="btn btn-sm btn-danger remove-field-btn">Remove</button>
                        </div>
                        <div class="card-body py-3">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="form-label">Name Attribute</label>
                                    <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][name]" value="${field ? field.name : ''}" required>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="form-label">Type</label>
                                    <select class="form-select form-select-sm field-type-select" name="fields[${fieldIndex}][type]">
                                        <option value="text" ${field && field.type == 'text' ? 'selected' : ''}>Text</option>
                                        <option value="hidden" ${field && field.type == 'hidden' ? 'selected' : ''}>Hidden</option>
                                        <option value="email" ${field && field.type == 'email' ? 'selected' : ''}>Email</option>
                                        <option value="number" ${field && field.type == 'number' ? 'selected' : ''}>Number</option>
                                        <option value="textarea" ${field && field.type == 'textarea' ? 'selected' : ''}>Textarea</option>
                                        <option value="select" ${field && field.type == 'select' ? 'selected' : ''}>Select Dropdown</option>
                                        <option value="radio" ${field && field.type == 'radio' ? 'selected' : ''}>Radio</option>
                                        <option value="checkbox" ${field && field.type == 'checkbox' ? 'selected' : ''}>Checkbox</option>
                                        <option value="date" ${field && field.type == 'date' ? 'selected' : ''}>Date</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="form-label">Label</label>
                                    <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][label]" value="${field ? (field.label || '') : ''}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="form-label">Placeholder</label>
                                    <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][placeholder]" value="${field ? (field.placeholder || '') : ''}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="form-label">Default Value</label>
                                    <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][default_value]" value="${field ? (field.default_value || '') : ''}">
                                </div>
                                <div class="col-md-6 mb-2 options-container ${(!field || !['select', 'radio', 'checkbox'].includes(field.type)) ? 'd-none' : ''}">
                                    <label class="form-label">Options (JSON Array)</label>
                                    <input type="text" class="form-control form-control-sm" name="fields[${fieldIndex}][options]" placeholder='["Option 1", "Option 2"]' value='${optionsValue}'>
                                </div>
                                <div class="col-md-3 mb-2 d-flex align-items-end pb-1">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" name="fields[${fieldIndex}][is_required]" id="req_${fieldIndex}" ${isChecked}>
                                        <label class="form-check-label" for="req_${fieldIndex}"> Required Field </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`;
>>>>>>> abc12e1496a366073d08df554a95958a72523d9a

                container.append(html);
                fieldIndex++;
            }

            if (existingFields.length > 0) {
                existingFields.forEach(f => renderField(f));
            } else {
                // Render one empty field by default
                renderField();
            }

            $('#add-field-btn').click(function () {
                renderField();
            });

            $(document).on('click', '.remove-field-btn', function () {
                $(this).closest('.field-item').remove();
            });

            $(document).on('change', '.field-type-select', function () {
                let val = $(this).val();
                let optionsContainer = $(this).closest('.card-body').find('.options-container');
                if (['select', 'radio', 'checkbox'].includes(val)) {
                    optionsContainer.removeClass('d-none');
                } else {
                    optionsContainer.addClass('d-none');
                }
            });
        });
    </script>
@endsection