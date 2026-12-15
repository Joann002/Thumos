<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHabitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'frequency' => ['required', 'in:daily,weekly,monthly'],
            'target_days' => ['nullable', 'array'],
            'target_days.*' => ['integer', 'between:0,6'],
            'reminder_time' => ['nullable', 'date_format:H:i'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please provide a name for your habit.',
            'frequency.required' => 'Please select how often you want to track this habit.',
            'frequency.in' => 'Frequency must be daily, weekly, or monthly.',
            'target_days.*.between' => 'Target days must be between 0 (Sunday) and 6 (Saturday).',
        ];
    }
}
