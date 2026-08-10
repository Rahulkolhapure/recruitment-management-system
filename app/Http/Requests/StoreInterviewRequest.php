<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_application_id' => [
                'required',
                'integer',
                'exists:job_applications,id',
            ],

            'round' => [
                'required',
                'string',
                'max:100',
            ],

            'interviewer_name' => [
                'required',
                'string',
                'max:255',
            ],

            'interviewer_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'mode' => [
                'required',
                Rule::in([
                    'Online',
                    'Offline',
                ]),
            ],

            'scheduled_at' => [
                'required',
                'date',
                'after:now',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'feedback' => [
                'nullable',
                'string',
            ],

            'result' => [
                'required',
                Rule::in([
                    'Pending',
                    'Pass',
                    'Fail',
                ]),
            ],
        ];
    }
}