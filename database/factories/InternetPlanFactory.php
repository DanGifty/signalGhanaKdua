<?php

namespace Database\Factories;

use App\Models\InternetPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<InternetPlan>
 */
class InternetPlanFactory extends Factory
{
    protected $model = InternetPlan::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name) . '-' . $this->faker->unique()->numberBetween(100, 999),
            'badge' => $this->faker->optional()->randomElement(['Best Value', 'Most Popular', 'Premium Plan']),
            'category' => $this->faker->randomElement(['Data Plan', 'Unlimited Plan']),
            'price' => $this->faker->randomFloat(2, 5, 300),
            'data_allowance' => $this->faker->randomElement(['2 GB Data', '5 GB Data', '30 GB Data', 'Unlimited']),
            'duration' => $this->faker->randomElement(['12 Hours', '24 Hours', '3 Days', '30 Days']),
            'features' => ['Instant SMS', 'Secure Payment'],
            'accent_color' => '#0f766e',
            'is_featured' => $this->faker->boolean(20),
            'sort_order' => $this->faker->numberBetween(1, 20),
        ];
    }
}