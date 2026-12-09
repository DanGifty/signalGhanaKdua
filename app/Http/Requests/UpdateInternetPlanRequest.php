<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInternetPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $internetPlan = $this->route('internetPlan');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('internet_plans', 'slug')->ignore($internetPlan?->id)],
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