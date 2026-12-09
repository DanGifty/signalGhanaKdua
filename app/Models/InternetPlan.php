<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Voucher;

class InternetPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'badge',
        'category',
        'price',
        'data_allowance',
        'duration',
        'features',
        'accent_color',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'price' => 'decimal:2',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<VoucherOrder, $this>
     */
    public function voucherOrders(): HasMany
    {
        return $this->hasMany(VoucherOrder::class);
    }

    /**
     * @return HasMany<Voucher, $this>
     */
    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class, 'package_id');
    }

    /**
     * @return HasMany<Voucher, $this>
     */
    public function activeVouchers(): HasMany
    {
        return $this->vouchers()->where('status', 'active');
    }
}