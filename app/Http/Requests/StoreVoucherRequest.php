<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVoucherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'voucher_code' => ['required', 'max:255', 'unique:vouchers,voucher_code'],
            'package_id' => ['required', 'integer', 'exists:internet_plans,id'],
            'price' => ['required', 'numeric', 'min:0'],            
            'recipient_phone' => ['nullable', 'string', 'max:30'],
            'expiry_date' => ['nullable', 'date'],
            'purchased_date' => ['nullable', 'date'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'payment_reference' => ['nullable', 'string', 'max:100'],
            'resent_count' => ['nullable', 'integer', 'min:0'],
            'batch_id' => ['nullable', 'string', 'max:100'],
        ];
    }
}