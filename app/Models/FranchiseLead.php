<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class FranchiseLead extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    protected $table = 'franchise_leads';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'email',
        'mobile',
        'state',
        'city',
        'pincode',
        'occupation',
        'invest',
        'latitude',
        'longitude',
        'lead_type',
        'utm_source',
        'utm_campaign',
        'utm_term',
        'utm_device',
        'utm_creative',
        'utm_adgroup',
        'utm_content',
        'utm_adset',
        'store_area',
        'ref_code',
        'source_url',
        'role',
        'otp_status',
        'crm_status',
        'crm_response',
        'agnyx_status',
        'agnyx_response',
        'mail_status'
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}