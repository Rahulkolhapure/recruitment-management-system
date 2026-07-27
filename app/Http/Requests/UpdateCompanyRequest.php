<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],

            'email' => [
                'nullable',
                'email',
                Rule::unique('companies')
                    ->ignore($this->company)
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'website' => ['nullable', 'url'],

            'status' => ['required', 'boolean'],
        ];
    }
}