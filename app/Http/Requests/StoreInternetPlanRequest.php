<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInternetPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:internet_plans,slug'],
            'badge' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'data_allowance' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:255'],
            'features' => ['nullable', 'string', 'max:2000'],
            'accent_color' => ['nullable', 'string', 'max:32'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
