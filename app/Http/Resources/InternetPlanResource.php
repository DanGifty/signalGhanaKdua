<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\InternetPlan */
class InternetPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'badge' => $this->badge,
            'category' => $this->category,
            'price' => (string) $this->price,
            'data_allowance' => $this->data_allowance,
            'duration' => $this->duration,
            'features' => $this->features ?? [],
            'accent_color' => $this->accent_color,
            'is_featured' => $this->is_featured,
            'sort_order' => $this->sort_order,
            'has_active_voucher' => (int) ($this->active_vouchers_count ?? 0) > 0,
        ];
    }
}