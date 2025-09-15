<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActorSubmissionRequest extends FormRequest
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
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('actors', 'email')
            ],
            'description' => [
                'required',
                'string',
                'min:10',
                'max:2000',
                Rule::unique('actors', 'description')
            ]
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email has already been submitted.',
            'description.required' => 'Actor description is required.',
            'description.min' => 'Actor description must be at least 10 characters.',
            'description.max' => 'Actor description cannot exceed 2000 characters.',
            'description.unique' => 'This description has already been submitted.',
        ];
    }
}
