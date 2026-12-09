<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSiteSettingsRequest;
use App\Models\Setting;

class AdminSettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #0b1f13 0%, #7f1d1d 50%, #166534 100%)',
                'surface' => '#0b1f13',
                'card' => 'rgba(15, 23, 42, 0.72)',
                'text' => '#fff7ed',
                'muted' => '#fde68a',
                'accent' => '#dc2626',
            ],
            'christmasMode' => Setting::get('christmas_mode', '0') === '1',
        ]);
    }

    public function update(UpdateSiteSettingsRequest $request)
    {
        Setting::set('christmas_mode', $request->boolean('christmas_mode') ? '1' : '0');

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Settings updated successfully.');
    }
}
