<?php

namespace Database\Factories;

use App\Models\InternetPlan;
use App\Models\VoucherOrder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<VoucherOrder>
 */
class VoucherOrderFactory extends Factory
{
    protected $model = VoucherOrder::class;

    public function definition(): array
    {
        return [
            'internet_plan_id' => InternetPlan::factory(),
            'reference' => 'SG-' . Str::upper(Str::random(8)),
            'full_name' => $this->faker->name(),
            'email' => $this->faker->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'payment_method' => $this->faker->randomElement(['mobile_money', 'card']),
            'total' => $this->faker->randomFloat(2, 5, 300),
            'voucher_code' => 'VC-' . Str::upper(Str::random(10)),
            'status' => 'pending',
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}