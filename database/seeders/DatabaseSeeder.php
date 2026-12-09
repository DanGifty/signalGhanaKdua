<?php

namespace Database\Seeders;

use App\Models\InternetPlan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $adminEmail = (string) env('SEED_ADMIN_EMAIL', 'admin@signalghana.com');
        $adminPassword = app()->environment('production')
            ? (string) env('SEED_ADMIN_PASSWORD', '')
            : (string) env('SEED_ADMIN_PASSWORD', 'password');

        if (! app()->environment('production')) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        if (! app()->environment('production') || $adminPassword !== '') {
            User::factory()->create([
                'name' => 'Signal Admin',
                'email' => $adminEmail,
                'password' => $adminPassword,
                'is_admin' => true,
            ]);
        }

        collect([
            [
                'name' => 'Daily Lite',
                'slug' => 'daily-lite',
                'badge' => 'Data Plan',
                'category' => 'Data Plan',
                'price' => 5,
                'data_allowance' => '2 GB Data',
                'duration' => '24 Hours',
                'features' => ['2GB Data', '24 Hours', 'Instant SMS'],
                'accent_color' => '#0f766e',
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Half-Day Unlimited',
                'slug' => 'half-day-unlimited',
                'badge' => 'Best Value',
                'category' => 'Unlimited Plan',
                'price' => 8,
                'data_allowance' => 'Unlimited',
                'duration' => '12 Hours',
                'features' => ['Unlimited Data', '12 Hours', 'No Throttling'],
                'accent_color' => '#be123c',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => '3-Day Saver',
                'slug' => '3-day-saver',
                'badge' => 'Data Plan',
                'category' => 'Data Plan',
                'price' => 10,
                'data_allowance' => '5 GB Data',
                'duration' => '3 Days',
                'features' => ['5GB Data', '3 Days', 'HD Streaming'],
                'accent_color' => '#c2410c',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Daily Unlimited',
                'slug' => 'daily-unlimited',
                'badge' => 'Unlimited Plan',
                'category' => 'Unlimited Plan',
                'price' => 15,
                'data_allowance' => 'Unlimited',
                'duration' => '24 Hours',
                'features' => ['Unlimited Data', '24 Hours', 'Gaming & Streaming'],
                'accent_color' => '#1d4ed8',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Monthly Starter',
                'slug' => 'monthly-starter',
                'badge' => 'Data Plan',
                'category' => 'Data Plan',
                'price' => 50,
                'data_allowance' => '30 GB Data',
                'duration' => '30 Days',
                'features' => ['30GB Data', '30 Days', 'Remote Work'],
                'accent_color' => '#0891b2',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Monthly Pro',
                'slug' => 'monthly-pro',
                'badge' => 'Most Popular',
                'category' => 'Data Plan',
                'price' => 150,
                'data_allowance' => '100 GB Data',
                'duration' => '30 Days',
                'features' => ['100GB Data', '30 Days', 'Family Sharing'],
                'accent_color' => '#7c3aed',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Monthly Unlimited',
                'slug' => 'monthly-unlimited',
                'badge' => 'Premium Plan',
                'category' => 'Unlimited Plan',
                'price' => 300,
                'data_allowance' => 'Unlimited',
                'duration' => '30 Days',
                'features' => ['Unlimited Data', '30 Days', 'VIP Bandwidth'],
                'accent_color' => '#0f172a',
                'is_featured' => false,
                'sort_order' => 7,
            ],
        ])->each(function (array $plan): void {
            InternetPlan::query()->updateOrCreate(
                ['slug' => $plan['slug']],
                $plan,
            );
        });
    }
}
