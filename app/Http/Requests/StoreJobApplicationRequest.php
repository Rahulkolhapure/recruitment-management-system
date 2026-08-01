<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'candidate_id' => [
                'required',
                'exists:candidates,id',
            ],

            'job_id' => [
                'required',
                'exists:job_posts,id',

                Rule::unique('job_applications')
                ->where(fn ($query) => $query->where(
                    'candidate_id',
                    $this->candidate_id
                )),
            ],

            'applied_at' => [
                'required',
                'date',
            ],

            'status' => [
                'required',
                Rule::in([
                    'Applied',
                    'Screening',
                    'Interview',
                    'Selected',
                    'Offered',
                    'Joined',
                    'Rejected',
                ]),
            ],

            'source' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

            Rule::unique('job_applications')
                ->where(function ($query) {
                    return $query
                        ->where('candidate_id', $this->candidate_id)
                        ->where('job_id', $this->job_id);
                }),
        ];
    }

    public function messages(): array
    {
        return [
            'candidate_id.exists' => 'Candidate does not exist.',
            'job_id.exists' => 'Job does not exist.',
        ];
    }
}