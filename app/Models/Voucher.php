<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\InternetPlan;
use App\Models\User;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'voucher_code',
        'package_id',
        'price',
        'status',
        'recipient_phone',
        'uploaded_by',
        'expiry_date',
        'purchased_date',
        'customer_phone',
        'reference_number',
        'payment_method',
        'payment_reference',
        'resent_count',
        'batch_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'expiry_date' => 'date',
            'purchased_date' => 'date',
            'resent_count' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<InternetPlan, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(InternetPlan::class, 'package_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}