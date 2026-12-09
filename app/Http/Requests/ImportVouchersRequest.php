<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportVouchersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'package_id' => ['required', 'integer', 'exists:internet_plans,id'],
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ];
    }

        public function messages(): array
        {
            return [
                'file.mimes' => 'The file must be an Excel or CSV file.',
                'package_id.required' => 'The package ID is required.',
                'package_id.integer' => 'The package ID must be an integer.',
                'package_id.exists' => 'The selected package ID is invalid.',
            ];
        }
}