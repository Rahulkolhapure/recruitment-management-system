<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],

            'email' => [
                'required',
                'email',
                Rule::unique('candidates', 'email')->ignore($this->candidate),
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'total_experience' => ['nullable', 'numeric', 'min:0'],

            'current_company' => ['nullable', 'string', 'max:255'],
            'current_designation' => ['nullable', 'string', 'max:255'],

            'current_ctc' => ['nullable', 'numeric', 'min:0'],
            'expected_ctc' => ['nullable', 'numeric', 'min:0'],

            'notice_period' => ['nullable', 'integer', 'min:0'],

            'current_location' => ['nullable', 'string', 'max:255'],
            'preferred_location' => ['nullable', 'string', 'max:255'],

            'resume' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx',
                'max:5120',
            ],

            'summary' => ['nullable', 'string'],

            'status' => [
                'required',
                'in:New,Screening,Interview,Selected,Rejected,On Hold'
            ],
        ];
    }
}