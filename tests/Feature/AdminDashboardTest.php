<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\InternetPlan;
use App\Models\User;
use App\Models\VoucherOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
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

    public function test_guest_is_redirected_to_login(): void
    {
        Auth::logout();

        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_admin_dashboard_loads(): void
    {
        $this->get('/admin')->assertOk();
    }

    public function test_admin_plans_page_loads(): void
    {
        $this->get('/admin/plans')->assertOk();
    }

    public function test_admin_voucher_orders_page_loads(): void
    {
        $this->get('/admin/voucher-orders')->assertOk();
    }

    public function test_admin_contact_messages_page_loads(): void
    {
        $this->get('/admin/contact-messages')->assertOk();
    }

    public function test_admin_plan_edit_page_loads(): void
    {
        $plan = InternetPlan::query()->firstOrFail();

        $this->get(route('admin.plans.edit', $plan))->assertOk();
    }

    public function test_admin_voucher_order_edit_page_loads(): void
    {
        $plan = InternetPlan::query()->firstOrFail();
        $order = VoucherOrder::factory()->create(['internet_plan_id' => $plan->id]);

        $this->get(route('admin.voucher-orders.edit', $order))->assertOk();
    }

    public function test_admin_contact_message_edit_page_loads(): void
    {
        $message = ContactMessage::factory()->create();

        $this->get(route('admin.contact-messages.edit', $message))->assertOk();
    }
}