<?php

namespace App\Http\Requests;

class UpdateCourseRequest extends StoreCourseRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        if ($this->input('starts_at') ===
            $this->route('course')->starts_at->format('Y-m-d\TH:i')) {
            $rules['starts_at'] = ['required', 'date_format:Y-m-d\TH:i'];
        }
        return $rules;
    }
}
