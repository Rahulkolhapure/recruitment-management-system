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
            'company_name' => [
                'required',
                'string',
                'max:255',
            ],

            'company_logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'website' => [
                'nullable',
                'url',
                'max:255',
            ],

            'industry' => [
                'nullable',
                'string',
                'max:255',
            ],

            'company_size' => [
                'nullable',
                'string',
                'max:100',
            ],

            'founded_year' => [
                'nullable',
                'integer',
                'digits:4',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'email' => [
                'nullable',
                'email',
                Rule::unique('companies')
                    ->ignore($this->company),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'country' => [
                'nullable',
                'string',
                'max:100',
            ],

            'state' => [
                'nullable',
                'string',
                'max:100',
            ],

            'city' => [
                'nullable',
                'string',
                'max:100',
            ],

            'address' => [
                'nullable',
                'string',
                'max:500',
            ],

            'pincode' => [
                'nullable',
                'string',
                'max:20',
            ],

            'status' => [
                'required',
                'boolean',
            ],
        ];
    }
}