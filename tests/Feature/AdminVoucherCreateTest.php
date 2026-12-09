<?php

namespace Tests\Feature;

use App\Models\InternetPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminVoucherCreateTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::query()->where('email', 'admin@signalghana.com')->firstOrFail();
        $this->actingAs($this->adminUser);
    }

    public function test_admin_voucher_create_page_loads(): void
    {
        $this->get(route('admin.vouchers.create'))->assertOk();
    }

    public function test_admin_can_store_voucher(): void
    {
        $plan = InternetPlan::query()->firstOrFail();

        $payload = [
            'voucher_code' => 'VC-TEST-1001',
            'package_id' => $plan->id,
            'price' => '25.00',
            'status' => 'draft',
            'recipient_phone' => '0240000000',
            'expiry_date' => now()->addMonth()->toDateString(),
            'purchased_date' => now()->toDateString(),
            'customer_phone' => '0241111111',
            'reference_number' => 'REF-1001',
            'payment_method' => 'mobile money',
            'payment_reference' => 'PAY-1001',
            'resent_count' => 0,
            'batch_id' => 'BATCH-1',
        ];

        $this->post(route('admin.vouchers.store'), $payload)
            ->assertRedirect(route('admin.vouchers.create'));

        $this->assertDatabaseHas('vouchers', [
            'voucher_code' => 'VC-TEST-1001',
            'package_id' => $plan->id,
            'price' => '25.00',
            'status' => 'active',
            'uploaded_by' => $this->adminUser->id,
        ]);

        $this->assertDatabaseCount('vouchers', 1);
    }
}