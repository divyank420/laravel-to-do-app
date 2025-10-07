<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateTaskRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // If we're only marking done, skip validation rules
        if ($this->has('mark_done')) {
            return [];
        }

        return [
            'description' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date', function ($attribute, $value, $fail) {
                if ($value && strtotime($value) < strtotime(now()->toDateString())) {
                    $fail('The due date must be a date not in the past.');
                }
            }],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        // If we're editing, redirect back to the index with ?edit={id} so the form remains in edit mode
        $editing = $this->input('editing');
        $url = url('/');
        if ($editing) {
            $url .= '?edit=' . urlencode($editing);
            if ($this->query('status')) {
                $url .= '&status=' . urlencode($this->query('status'));
            }
        }

        $response = redirect($url)->withErrors($validator)->withInput();
        throw new HttpResponseException($response);
    }
}

