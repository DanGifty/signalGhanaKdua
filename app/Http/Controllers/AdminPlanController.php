<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInternetPlanRequest;
use App\Http\Requests\UpdateInternetPlanRequest;
use App\Models\InternetPlan;

class AdminPlanController extends Controller
{
    public function create()
    {
        return view('admin.plans-create', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #1e1b4b 0%, #7c3aed 50%, #c026d3 100%)',
                'surface' => '#312e81',
                'card' => 'rgba(49, 46, 129, 0.75)',
                'text' => '#faf5ff',
                'muted' => '#e9d5ff',
                'accent' => '#fde68a',
            ],
        ]);
    }

    public function store(StoreInternetPlanRequest $request)
    {
        $validated = $request->validated();

        InternetPlan::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'badge' => $validated['badge'] ?? null,
            'category' => $validated['category'],
            'price' => $validated['price'],
            'data_allowance' => $validated['data_allowance'],
            'duration' => $validated['duration'],
            'features' => array_values(array_filter(array_map('trim', explode(',', $validated['features'] ?? '')))),
            'accent_color' => $validated['accent_color'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $validated['sort_order'],
        ]);

        return redirect()
            ->route('admin.plans')
            ->with('success', 'Plan created successfully.');
    }

    public function edit(InternetPlan $internetPlan)
    {
        return view('admin.plans-edit', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #1e1b4b 0%, #7c3aed 50%, #c026d3 100%)',
                'surface' => '#312e81',
                'card' => 'rgba(49, 46, 129, 0.75)',
                'text' => '#faf5ff',
                'muted' => '#e9d5ff',
                'accent' => '#fde68a',
            ],
            'plan' => $internetPlan,
        ]);
    }

    public function update(UpdateInternetPlanRequest $request, InternetPlan $internetPlan)
    {
        $validated = $request->validated();

        $internetPlan->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'badge' => $validated['badge'] ?? null,
            'category' => $validated['category'],
            'price' => $validated['price'],
            'data_allowance' => $validated['data_allowance'],
            'duration' => $validated['duration'],
            'features' => array_values(array_filter(array_map('trim', explode(',', $validated['features'] ?? '')))),
            'accent_color' => $validated['accent_color'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $validated['sort_order'],
        ]);

        return redirect()
            ->route('admin.plans')
            ->with('success', 'Plan updated successfully.');
    }
}