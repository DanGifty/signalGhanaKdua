<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVoucherOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', 'string', 'in:mobile_money,card'],
            'voucher_code' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:pending,processing,completed,failed,cancelled'],
            'notes' => ['nullable', 'string', 'max:4000'],
        ];
    }
}