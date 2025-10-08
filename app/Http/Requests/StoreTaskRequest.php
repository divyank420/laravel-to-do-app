<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'description' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date', function ($attribute, $value, $fail) {
                if ($value && strtotime($value) < strtotime(now()->toDateString())) {
                    $fail('The due date must be a date not in the past.');
                }
            }],
        ];
    }
}
