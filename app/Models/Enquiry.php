<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Enquiry extends Model
{
    use HasFactory;
    protected $table = 'enquiries';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','center_id','lead_owner','purpose_of_enquiry','daily_time_spend','job_aspiration','expected_joining_timeline','preferred_career_field','highest_qualification','college','date_of_passing','current_education_status','current_semester','current_shift','professional_course_status','other_professional_course_status','preferred_training_language','is_job_role','job_role','full_name','email_address','mobile_number','whatsapp_number','date_of_birth','address','state','city','pincode','guardian_identity','additional_guardian_details','father_name','father_occupation','other_father_occupation','mother_name','mother_occupation','other_mother_occupation','parent_mobile_number','expected_starting_salary','expected_monthly_salary_after_5_years','preferred_job_location','preferred_training_days','preferred_training_time','pink_form_source','previous_computer_knowledge','response_log','created_at',
    ];

    /**
     * Convert client local date/datetime string to application server timezone.
     *
     * @param string $dateStr
     * @param string|null $clientTz
     * @param bool $isEndDate
     * @return string|null
     */
    protected static function convertToServerTime($dateStr, $clientTz = null, $isEndDate = false)
    {
        if (empty($dateStr)) {
            return null;
        }

        try {
            $serverTz = config('app.timezone') ?: date_default_timezone_get();
            $dateStr = trim($dateStr);
            $hasTime = (strlen($dateStr) > 10 || strpos($dateStr, ':') !== false);

            if (!$hasTime) {
                $dateStr .= $isEndDate ? ' 23:59:59' : ' 00:00:00';
            }

            if (!empty($clientTz)) {
                $carbon = Carbon::parse($dateStr, $clientTz)->setTimezone($serverTz);
            } else {
                $carbon = Carbon::parse($dateStr)->setTimezone($serverTz);
            }

            return $carbon->toDateTimeString();
        } catch (\Throwable $e) {
            return $dateStr;
        }
    }

    
    public static function getWalkinLeads($requestData = [])
    {
       
        if ($requestData instanceof \Illuminate\Http\Request) {
            $requestData = $requestData->all();
        }
        $query = self::whereNotNull('response_log');

        // Client timezone (e.g. 'Asia/Kolkata', '+05:30', 'UTC')
        $clientTz = $requestData['timezone'] ?? $requestData['time_zone'] ?? $requestData['tz'] ?? null;

        // Date / Datetime range filtering on created_at using startdate and enddate (converted to server timezone)
        $startDate = $requestData['startdate'] ?? $requestData['start_date'] ?? null;
        if (!empty($startDate)) {
            
            $convertedStart = static::convertToServerTime($startDate, $clientTz, false);
            $query->where('created_at', '>=', $convertedStart);
        }

        $endDate = $requestData['enddate'] ?? $requestData['end_date'] ?? null;
        if (!empty($endDate)) {
            $convertedEnd = static::convertToServerTime($endDate, $clientTz, true);
            $query->where('created_at', '<=', $convertedEnd);
        }

        // Filter by fillable fields (exact value matching)
        $fillableFields = (new static)->getFillable();
        $fillableFields[] = 'id';

        // Keys that shouldn't be processed as standard column equality filters
        $reservedKeys = ['startdate', 'start_date', 'enddate', 'end_date', 'timezone', 'time_zone', 'tz', 'limit', 'per_page', 'page_limit', 'page', 'paginate', 'order_by', 'sort_by', 'order_direction', 'sort_order', 'search', 'keyword'];

        foreach ($fillableFields as $field) {
            if ($field === 'created_at' && (!empty($startDate) || !empty($endDate))) {
                continue;
            }

            if (isset($requestData[$field]) && $requestData[$field] !== '' && !in_array($field, $reservedKeys)) {
                $val = is_string($requestData[$field]) ? trim($requestData[$field]) : $requestData[$field];
                if ($field === 'created_at') {
                    $convertedSingle = static::convertToServerTime($val, $clientTz, false);
                    $query->where('created_at', $convertedSingle);
                } else {
                    $query->where($field, $val);
                }
            }
        }

        // Search / Keyword filter (exact value match across fields when 'search' or 'keyword' parameter is provided)
        if (!empty($requestData['search']) || !empty($requestData['keyword'])) {
            $search = is_string($requestData['search'] ?? $requestData['keyword']) ? trim($requestData['search'] ?? $requestData['keyword']) : ($requestData['search'] ?? $requestData['keyword']);
            $query->where(function ($q) use ($search, $fillableFields) {
                $first = true;
                foreach ($fillableFields as $field) {
                    if ($field === 'created_at' || $field === 'response_log') {
                        continue;
                    }
                    if ($first) {
                        $q->where($field, $search);
                        $first = false;
                    } else {
                        $q->orWhere($field, $search);
                    }
                }
            });
        }

        // Sorting
        $sortBy = $requestData['sort_by'] ?? $requestData['order_by'] ?? 'created_at';
        $sortOrder = strtolower($requestData['sort_order'] ?? $requestData['order_direction'] ?? 'desc');
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }
        if (in_array($sortBy, $fillableFields) || in_array($sortBy, ['id', 'created_at', 'updated_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Optional Limit & Pagination (defaults to fetching all records if limit is omitted)
        $limit = $requestData['limit'] ?? $requestData['per_page'] ?? $requestData['page_limit'] ?? null;

        if (!empty($requestData['paginate']) || isset($requestData['page'])) {
            $perPage = ($limit !== null && $limit !== 'all' && (int)$limit > 0) ? (int)$limit : 15;
            return $query->paginate($perPage);
        }

        if ($limit !== null && $limit !== 'all' && (int)$limit > 0) {
            return $query->limit((int)$limit)->get();
        }

        return $query->get();
    }
}