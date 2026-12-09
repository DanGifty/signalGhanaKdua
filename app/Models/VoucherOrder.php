<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'internet_plan_id',
        'reference',
        'full_name',
        'email',
        'phone',
        'payment_method',
        'total',
        'voucher_code',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<InternetPlan, $this>
     */
    public function internetPlan(): BelongsTo
    {
        return $this->belongsTo(InternetPlan::class);
    }
}