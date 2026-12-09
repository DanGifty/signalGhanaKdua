<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\InternetPlanResource;

/** @mixin \App\Models\VoucherOrder */
class VoucherOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'payment_method' => $this->payment_method,
            'total' => (string) $this->total,
            'voucher_code' => $this->voucher_code,
            'status' => $this->status,
            'notes' => $this->notes,
            'internet_plan' => InternetPlanResource::make($this->whenLoaded('internetPlan')),
        ];
    }
}