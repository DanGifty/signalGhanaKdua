<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\InternetPlan;
use App\Models\Voucher;
use App\Models\VoucherOrder;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $plans = InternetPlan::query()->orderBy('sort_order', 'asc')->get();
        $voucherOrders = VoucherOrder::query()->latest()->get();
        $contactMessages = ContactMessage::query()->latest()->get();
        $activeVouchers = Voucher::query()->where('status', 'active');

        $activeVouchersCount = (clone $activeVouchers)->count();
        $activeVouchersAmount = (clone $activeVouchers)->sum('price');
        $usedVouchersCount = Voucher::query()->where('status', 'used')->count();
        $usedVouchersAmount = Voucher::query()->where('status', 'used')->sum('price');
        $unusedVouchersCount = Voucher::query()->where('status', 'active')->count();
        $errorVouchersCount = Voucher::query()
            ->where('status', 'error')
            ->orWhere('status', 'failed')
            ->count();

        return view('admin.dashboard', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #0f172a 0%, #1d4ed8 45%, #0ea5e9 100%)',
                'surface' => '#0f172a',
                'card' => 'rgba(15, 23, 42, 0.72)',
                'text' => '#eff6ff',
                'muted' => '#bfdbfe',
                'accent' => '#fbbf24',
            ],
            'stats' => [
                ['label' => 'Plans', 'value' => $plans->count()],
                ['label' => 'Voucher Orders', 'value' => $voucherOrders->count()],
                ['label' => 'Contact Messages', 'value' => $contactMessages->count()],
                // ['label' => 'Featured Plans', 'value' => $plans->where('is_featured', true)->count()],
                ['label' => 'Active Vouchers', 'value' => $activeVouchersCount],
                ['label' => 'Active Voucher Amount', 'value' => 'GH₵ ' . number_format((float) $activeVouchersAmount, 2)],
                ['label' => 'Used Vouchers', 'value' => $usedVouchersCount],
                ['label' => 'Used Voucher Amount', 'value' => 'GH₵ ' . number_format((float) $usedVouchersAmount, 2)],
                ['label' => 'Unused Vouchers', 'value' => $unusedVouchersCount],
                ['label' => 'Error Vouchers', 'value' => $errorVouchersCount],
            ],
            'plans' => $plans,
            'voucherOrders' => $voucherOrders->take(5),
            'contactMessages' => $contactMessages->take(5),
        ]);
    }

    public function plans()
    {
        return view('admin.plans', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #1e1b4b 0%, #7c3aed 50%, #c026d3 100%)',
                'surface' => '#312e81',
                'card' => 'rgba(49, 46, 129, 0.75)',
                'text' => '#faf5ff',
                'muted' => '#e9d5ff',
                'accent' => '#fde68a',
            ],
            'plans' => InternetPlan::query()->orderBy('sort_order', 'asc')->get(),
        ]);
    }

    public function voucherOrders()
    {
        return view('admin.voucher-orders', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #3b0764 0%, #be123c 50%, #fb7185 100%)',
                'surface' => '#4c1d95',
                'card' => 'rgba(76, 29, 149, 0.72)',
                'text' => '#fff1f2',
                'muted' => '#ffe4e6',
                'accent' => '#fcd34d',
            ],
            'voucherOrders' => VoucherOrder::query()->with('internetPlan')->latest()->get(),
        ]);
    }

    public function contactMessages()
    {
        return view('admin.contact-messages', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #052e16 0%, #15803d 50%, #84cc16 100%)',
                'surface' => '#14532d',
                'card' => 'rgba(20, 83, 45, 0.72)',
                'text' => '#f0fdf4',
                'muted' => '#dcfce7',
                'accent' => '#fde68a',
            ],
            'contactMessages' => ContactMessage::query()->latest()->get(),
        ]);
    }
}