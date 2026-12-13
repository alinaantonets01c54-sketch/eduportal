<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'regex:/^Д-\d{3}$/u',
                Rule::unique('courses', 'code')->ignore($this->route('course'))],
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'direction_id' => ['required', 'integer', 'exists:directions,id'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:now'],
            'ends_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:starts_at'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10000'],
            'status' => ['required', 'in:draft,published,archived'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return ['starts_at.after' => 'Дата початку потоку має бути в майбутньому.'];
    }

    public function attributes(): array
    {
        return ['code' => 'шифр', 'title' => 'назва', 'description' => 'анотація',
            'direction_id' => 'напрям', 'starts_at' => 'початок потоку',
            'ends_at' => 'завершення потоку', 'capacity' => 'квота місць',
            'status' => 'статус', 'image' => 'зображення'];
    }
}
