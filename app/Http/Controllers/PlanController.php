<?php

namespace App\Http\Controllers;

use App\Http\Resources\InternetPlanResource;
use App\Models\InternetPlan;

class PlanController extends Controller
{
    public function index()
    {
        return view('pages.plans', [
            'theme' => [
                'name' => 'sunset',
                'background' => 'linear-gradient(160deg, #2b1a05 0%, #c2410c 50%, #f59e0b 100%)',
                'surface' => '#451a03',
                'card' => 'rgba(255,255,255,0.08)',
                'text' => '#fff7ed',
                'muted' => '#ffedd5',
                'accent' => '#fde68a',
            ],
            'plans' => InternetPlanResource::collection(
                InternetPlan::query()
                    ->withCount('activeVouchers')
                    ->orderBy('sort_order', 'asc')
                    ->get()
            )->resolve(),
        ]);
    }

    public function show(InternetPlan $internetPlan)
    {
        $internetPlan->loadCount('activeVouchers');

        return view('pages.plan-show', [
            'theme' => [
                'name' => 'violet',
                'background' => 'linear-gradient(160deg, #1f1147 0%, #5b21b6 50%, #c026d3 100%)',
                'surface' => '#2e1065',
                'card' => 'rgba(255,255,255,0.1)',
                'text' => '#faf5ff',
                'muted' => '#f3e8ff',
                'accent' => '#f9a8d4',
            ],
            'plan' => InternetPlanResource::make($internetPlan)->resolve(),
            'plans' => InternetPlanResource::collection(
                InternetPlan::query()->whereKeyNot($internetPlan->getKey())->orderBy('sort_order', 'asc')->get()
            )->resolve(),
        ]);
    }
}