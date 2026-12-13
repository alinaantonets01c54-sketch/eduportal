<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    /** Порожні рядки напрямів (обидва поля пусті) прибираємо до валідації. */
    protected function prepareForValidation(): void
    {
        $directions = collect($this->input('directions', []))
            ->filter(fn ($row) => is_array($row) && (trim($row['title'] ?? '') !== '' || trim($row['text'] ?? '') !== ''))
            ->values()
            ->all();
        $this->merge(['directions' => $directions]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:80'],
            'tagline' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string', 'max:100'],
            'specialization' => ['required', 'string', 'max:150'],
            'group' => ['required', 'string', 'max:20'],
            'goal' => ['required', 'string', 'min:20', 'max:3000'],
            'directions' => ['required', 'array', 'min:1', 'max:8'],
            'directions.*.title' => ['required', 'string', 'max:60'],
            'directions.*.text' => ['required', 'string', 'max:400'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'ім’я',
            'tagline' => 'підпис',
            'status' => 'статус',
            'specialization' => 'спеціалізація',
            'group' => 'група',
            'goal' => 'мета',
            'directions' => 'напрями',
            'directions.*.title' => 'назва напряму',
            'directions.*.text' => 'опис напряму',
        ];
    }

    public function messages(): array
    {
        return ['directions.required' => 'Додайте хоча б один напрям.'];
    }
}
