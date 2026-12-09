<?php

namespace App\Http\Controllers;

use App\Http\Resources\InternetPlanResource;
use App\Models\InternetPlan;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $christmasMode = Setting::get('christmas_mode', '0') === '1';

        $theme = $christmasMode
            ? [
                'name' => 'christmas',
                'background' => 'linear-gradient(160deg, #0b1f13 0%, #7f1d1d 55%, #166534 100%)',
                'surface' => '#0b1f13',
                'card' => 'rgba(255,255,255,0.08)',
                'text' => '#fff7ed',
                'muted' => '#fde68a',
                'accent' => '#dc2626',
            ]
            : [
                'name' => 'sky',
                'background' => 'linear-gradient(160deg, #0c1d4f 0%, #1e40af 52%, #3b82f6 100%)',
                'surface' => '#0c1d4f',
                'card' => 'rgba(255,255,255,0.08)',
                'text' => '#eff6ff',
                'muted' => '#bfdbfe',
                'accent' => '#fbbf24',
            ];

        return view('pages.home', [
            'theme' => $theme,
            'christmasMode' => $christmasMode,
            // 'stats' => [
            //     ['value' => '99.9%', 'label' => 'Uptime'],
            //     ['value' => '24/7', 'label' => 'Support'],
            //     ['value' => '100+', 'label' => 'Mbps Speed'],
            // ],
            'steps' => [
                ['number' => '1', 'title' => 'Choose Plan', 'body' => 'Select the internet package that fits your needs.'],
                ['number' => '2', 'title' => 'Make Payment', 'body' => 'Pay securely via Mobile Money or card.'],
                ['number' => '3', 'title' => 'Get Code', 'body' => 'Receive your voucher on-screen and by SMS.'],
                ['number' => '4', 'title' => 'Connect', 'body' => 'Use the code to go online immediately.'],
            ],
            'highlights' => [
                ['icon' => '🔄', 'title' => 'Dual Gateway', 'body' => 'Zero rate of failure'],
                ['icon' => '👨‍💻', 'title' => '24/7 Support', 'body' => 'Expert team available'],
                ['icon' => '💳', 'title' => 'Secure Payments', 'body' => 'Paystack secured'],
                ['icon' => '📱', 'title' => 'Instant Delivery', 'body' => 'SMS + on-screen'],
            ],
            'plans' => InternetPlanResource::collection(
                InternetPlan::query()
                    ->withCount('activeVouchers')
                    ->orderBy('sort_order', 'asc')
                    ->get()
            )->resolve(),
        ]);
    }
}