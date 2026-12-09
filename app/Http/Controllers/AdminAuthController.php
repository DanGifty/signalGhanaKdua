<?php

namespace App\Http\Controllers;

class AdminAuthController
{
    public function create()
    {
        return view('admin.auth.login', [
            'theme' => [
                'background' => 'linear-gradient(160deg, #020617 0%, #1e3a8a 48%, #38bdf8 100%)',
                'surface' => '#0f172a',
                'card' => 'rgba(15, 23, 42, 0.72)',
                'text' => '#eff6ff',
                'muted' => '#bfdbfe',
                'accent' => '#fbbf24',
            ],
        ]);
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! \Illuminate\Support\Facades\Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'The provided credentials are incorrect.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if (! $request->user()?->is_admin) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'You are not authorized to access the admin area.'])
                ->onlyInput('email');
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(\Illuminate\Http\Request $request)
    {
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}