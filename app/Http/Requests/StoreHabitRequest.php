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
        return true; // We authorize authenticated users; resource checking happens in Policies
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'color' => ['required', 'string', 'in:primary,success,danger,warning,info,dark,secondary'],
            'icon' => ['required', 'string', 'max:50'],
            'frequency' => ['required', 'in:daily,weekly'],
            'target_count' => ['required', 'integer', 'min:1', 'max:100'],
            'reminder_time' => ['nullable', 'date_format:H:i'],
        ];
    }
}
