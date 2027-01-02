<?php

namespace App\Traits;

use App\Models\CustomFields;
use App\Models\CustomFieldValue;

trait HasCustomFields
{
    /**
     * Boot the trait and hook into Eloquent events.
     */
    protected static function bootHasCustomFields()
    {
        static::saved(function ($model) {
            if (request()->has('custom_fields_submitted')) {
                $model->saveCustomFieldsFromRequest(request()->input('custom_fields', []));
            }
        });

        static::deleting(function ($model) {
            // Delete custom field values when the model is deleted
            if (method_exists($model, 'isForceDeleting') && $model->isForceDeleting()) {
                $model->customFieldValues()->delete();
            } else if (!method_exists($model, 'isForceDeleting')) {
                $model->customFieldValues()->delete();
            }
        });
    }

    /**
     * Get the custom field values associated with this model.
     */
    public function customFieldValues()
    {
        return $this->morphMany(CustomFieldValue::class, 'model');
    }

    protected static $cachedAssignedFields = [];

    /**
     * Get all custom field definitions assigned to this model.
     */
    public function getAssignedCustomFields()
    {
        $class = get_class($this);
        $key = $class . '_' . ($this->getKey() ?: 'null');
        if (isset(static::$cachedAssignedFields[$key])) {
            return static::$cachedAssignedFields[$key];
        }

        try {
            $fields = CustomFields::whereHas('group.models', function ($query) use ($class) {
                $query->where('model_type', $class)
                    ->where(function ($q) {
                        $q->whereNull('model_id')
                            ->orWhere('model_id', $this->getKey());
                    });
            })->whereHas('group', function ($query) {
                $query->where('status', 'active');
            })->get();

            return static::$cachedAssignedFields[$key] = $fields;
        } catch (\Throwable $e) {
            return static::$cachedAssignedFields[$key] = collect();
        }
    }

    /**
     * Save custom fields from an array of inputs.
     */
    public function saveCustomFields(array $values)
    {
        $assignedFields = $this->getAssignedCustomFields();
        foreach ($assignedFields as $field) {
            $value = array_key_exists($field->name, $values) ? $values[$field->name] : null;

            if (is_array($value)) {
                $value = json_encode($value);
            }

            $this->customFieldValues()->updateOrCreate(
                ['custom_field_id' => $field->id],
                ['value' => $value]
            );
        }

        $this->unsetRelation('customFieldValues');
    }

    /**
     * Save custom fields from request data.
     */
    public function saveCustomFieldsFromRequest(array $requestValues)
    {
        $assignedFields = $this->getAssignedCustomFields();
        foreach ($assignedFields as $field) {
            $value = null;
            if (isset($requestValues[$field->name])) {
                $value = $requestValues[$field->name];
            }

            if (is_array($value)) {
                $value = json_encode($value);
            }

            $this->customFieldValues()->updateOrCreate(
                ['custom_field_id' => $field->id],
                ['value' => $value]
            );
        }

        $this->unsetRelation('customFieldValues');
    }

    /**
     * Helper to get a custom field value directly by field name.
     */
    public function getCustomField($fieldName, $default = null)
    {
        $field = CustomFields::where('name', $fieldName)->first();
        if (!$field) {
            return $default;
        }

        $valueObj = $this->customFieldValues()->where('custom_field_id', $field->id)->first();
        if (!$valueObj) {
            return $default;
        }

        $value = $valueObj->value;

        // If the value is JSON, decode it (like select multiselect, checkboxes, or relation)
        if ($field->type === 'checkbox' || $field->type === 'relation' || ($field->type === 'select' && $this->isJson($value))) {
            return $this->isJson($value) ? json_decode($value, true) : $value;
        }

        return $value;
    }

    /**
     * Determine if a string is valid JSON.
     */
    private function isJson($string)
    {
        if (!is_string($string)) {
            return false;
        }
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }

    /**
     * Extract unique positive integer IDs from a custom field value or config list.
     */
    protected function extractCustomFieldIds($rawValue): array
    {
        if (is_null($rawValue) || $rawValue === '') {
            return [];
        }

        if (is_string($rawValue)) {
            $trimmed = trim($rawValue);
            if ($this->isJson($trimmed)) {
                $rawValue = json_decode($trimmed, true);
            } else {
                $rawValue = preg_split('/\s*,\s*/', $trimmed, -1, PREG_SPLIT_NO_EMPTY);
            }
        }

        if (!is_array($rawValue)) {
            $rawValue = [$rawValue];
        }

        return array_values(array_unique(array_filter(
            array_map('intval', $rawValue),
            fn ($id) => $id > 0
        )));
    }

    /**
     * Resolve related record IDs configured for this model via custom fields or named keys.
     */
    public function getRelatedCustomFieldIds(string $relatedModelClass, array $preferredFieldNames = []): array
    {
        $ids = [];

        // 1. Check explicit named custom field attributes first (e.g. $adPage->employability, $adPage->ad_question_set)
        foreach ($preferredFieldNames as $fieldName) {
            $directValue = $this->getCustomField($fieldName);
            if ($directValue !== null && $directValue !== '') {
                $ids = array_merge($ids, $this->extractCustomFieldIds($directValue));
            }
        }

        if (!empty($ids)) {
            return array_values(array_unique($ids));
        }

        // 2. Fall back to any assigned active relation field matching $relatedModelClass
        $assignedFields = $this->getAssignedCustomFields();
        $preferredLower = array_map('strtolower', $preferredFieldNames);

        $matchingFields = $assignedFields->filter(function ($field) use ($relatedModelClass, $preferredLower) {
            if ($field->type === 'relation') {
                $config = is_string($field->options) ? json_decode($field->options, true) : $field->options;
                if (is_array($config) && !empty($config['model']) && strcasecmp(trim($config['model']), $relatedModelClass) === 0) {
                    return true;
                }
            }

            return in_array(strtolower($field->name), $preferredLower, true);
        });

        $storedValues = $this->getKey() ? $this->customFieldValues : collect();

        foreach ($matchingFields as $field) {
            $valueObj = $storedValues->firstWhere('custom_field_id', $field->id);
            if ($valueObj) {
                $ids = array_merge($ids, $this->extractCustomFieldIds($valueObj->value));
                continue;
            }

            if ($field->type === 'relation') {
                $config = is_string($field->options) ? json_decode($field->options, true) : $field->options;
                if (is_array($config) && ($config['relation_type'] ?? 'all') === 'specific' && !empty($config['records'])) {
                    $ids = array_merge($ids, $this->extractCustomFieldIds($config['records']));
                }
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Override Eloquent's dynamic attribute getter to fetch custom fields.
     */
    public function getAttribute($key)
    {
        // Prevent infinite recursion when checking the primary key on a new model
        if ($key === $this->getKeyName()) {
            return parent::getAttribute($key);
        }

        // 1. Get standard Eloquent value first
        $parentValue = parent::getAttribute($key);
        if ($parentValue !== null) {
            return $parentValue;
        }

        // 2. If standard attribute is null but is a table column, respect it
        if (array_key_exists($key, $this->attributes)) {
            return $parentValue;
        }

        // 3. Fallback to custom fields check
        // Check if there is an assigned custom field with this name
        $assignedFields = $this->getAssignedCustomFields();
        if ($assignedFields->contains('name', $key)) {
            return $this->getCustomField($key);
        }

        return $parentValue;
    }
}
