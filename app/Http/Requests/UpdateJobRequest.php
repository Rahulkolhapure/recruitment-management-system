<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id' => [
                'required',
                'exists:companies,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'job_code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('job_posts', 'job_code')
                    ->ignore($this->job),
            ],

            'description' => [
                'required',
                'string',
            ],

            'experience_min' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'experience_max' => [
                'nullable',
                'numeric',
                'gte:experience_min',
            ],

            'salary_min' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'salary_max' => [
                'nullable',
                'numeric',
                'gte:salary_min',
            ],

            'employment_type' => [
                'required',
                Rule::in([
                    'Full Time',
                    'Part Time',
                    'Contract',
                    'Internship',
                    'Freelance',
                ]),
            ],

            'work_mode' => [
                'required',
                Rule::in([
                    'Onsite',
                    'Remote',
                    'Hybrid',
                ]),
            ],

            'openings' => [
                'required',
                'integer',
                'min:1',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'expiry_date' => [
                'nullable',
                'date',
            ],

            'status' => [
                'required',
                Rule::in([
                    'Draft',
                    'Open',
                    'Closed',
                    'On Hold',
                ]),
            ],
        ];
    }
}