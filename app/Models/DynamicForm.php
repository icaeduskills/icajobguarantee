<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DynamicForm extends Model
{
    protected $fillable = [
        'name', 'post_method', 'action_route', 'custom_label', 
        'multi_line_quote', 'button_type', 'button_label', 
        'email_options', 'redirect_url', 'webhook_url', 'include_file', 'status'
    ];

    protected $casts = [
        'email_options' => 'array',
    ];

    public function fields()
    {
        return $this->hasMany(DynamicFormField::class, 'dynamic_form_id')->orderBy('sort_order', 'asc');
    }
    public function submissions()
    {
        return $this->hasMany(DynamicFormSubmission::class, 'dynamic_form_id');
    }
}
