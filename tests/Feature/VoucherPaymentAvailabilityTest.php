<?php

namespace Tests\Feature;

use App\Models\InternetPlan;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherOrder;
use App\Services\PaymentServices;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class VoucherPaymentAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_payment_redirects_back_when_no_active_voucher_exists_for_selected_package(): void
    {
        $plan = InternetPlan::query()->firstOrFail();

        $response = $this->from(route('voucher-orders.create', ['internetPlan' => $plan->slug]))
            ->post(route('voucher-payment'), [
                'internet_plan_id' => $plan->id,
                'full_name' => 'Test Customer',
                'email' => 'test@example.com',
                'phone' => '0240000000',
                'payment_method' => 'mobile_money',
            ]);

        $response->assertRedirect(route('voucher-orders.create', ['internetPlan' => $plan->slug]));
        $response->assertSessionHas('error', 'This package is currently unavailable. Please choose another package.');
        $this->assertDatabaseCount('voucher_orders', 0);
    }

    public function test_callback_marks_order_paid_and_consumes_only_one_active_voucher(): void
    {
        $plan = InternetPlan::query()->firstOrFail();
        $uploader = User::factory()->create();

        Voucher::query()->create([
            'voucher_code' => 'VC-CB-001',
            'package_id' => $plan->id,
            'price' => $plan->price,
            'status' => 'active',
            'uploaded_by' => $uploader->id,
        ]);

        Voucher::query()->create([
            'voucher_code' => 'VC-CB-002',
            'package_id' => $plan->id,
            'price' => $plan->price,
            'status' => 'active',
            'uploaded_by' => $uploader->id,
        ]);

        $order = VoucherOrder::factory()->create([
            'internet_plan_id' => $plan->id,
            'reference' => 'SG-CALLBACK1',
            'voucher_code' => null,
            'status' => 'pending',
        ]);

        $this->mock(PaymentServices::class, function (MockInterface $mock) use ($order): void {
            $mock->shouldReceive('verifyTransaction')
                ->once()
                ->with($order->reference)
                ->andReturn([
                    'status' => true,
                    'data' => [
                        'status' => 'success',
                        'reference' => $order->reference,
                        'gateway_response' => 'Approved',
                    ],
                ]);
        });

        $response = $this->get(route('payment.callback', ['reference' => $order->reference]));

        $response->assertRedirect(route('payment.success', ['reference' => $order->reference]));

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertNotNull($order->voucher_code);

        $this->assertDatabaseCount('vouchers', 2);
        $this->assertDatabaseHas('vouchers', [
            'voucher_code' => $order->voucher_code,
            'status' => 'used',
            'reference_number' => $order->reference,
        ]);
        $this->assertSame(1, Voucher::query()->where('package_id', $plan->id)->where('status', 'used')->count());
    }

    public function test_callback_replay_does_not_consume_another_voucher_for_paid_order(): void
    {
        $plan = InternetPlan::query()->firstOrFail();
        $uploader = User::factory()->create();

        $usedVoucher = Voucher::query()->create([
            'voucher_code' => 'VC-USED-001',
            'package_id' => $plan->id,
            'price' => $plan->price,
            'status' => 'used',
            'uploaded_by' => $uploader->id,
            'reference_number' => 'SG-REPLAY1',
        ]);

        Voucher::query()->create([
            'voucher_code' => 'VC-ACTIVE-001',
            'package_id' => $plan->id,
            'price' => $plan->price,
            'status' => 'active',
            'uploaded_by' => $uploader->id,
        ]);

        $order = VoucherOrder::factory()->create([
            'internet_plan_id' => $plan->id,
            'reference' => 'SG-REPLAY1',
            'voucher_code' => $usedVoucher->voucher_code,
            'status' => 'paid',
        ]);

        $this->mock(PaymentServices::class, function (MockInterface $mock) use ($order): void {
            $mock->shouldReceive('verifyTransaction')
                ->once()
                ->with($order->reference)
                ->andReturn([
                    'status' => true,
                    'data' => [
                        'status' => 'success',
                        'reference' => $order->reference,
                        'gateway_response' => 'Approved',
                    ],
                ]);
        });

        $response = $this->get(route('payment.callback', ['reference' => $order->reference]));

        $response->assertRedirect(route('payment.success', ['reference' => $order->reference]));

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertSame('VC-USED-001', $order->voucher_code);
        $this->assertDatabaseHas('vouchers', [
            'voucher_code' => 'VC-ACTIVE-001',
            'status' => 'active',
        ]);
        $this->assertSame(1, Voucher::query()->where('package_id', $plan->id)->where('status', 'used')->count());
    }
}