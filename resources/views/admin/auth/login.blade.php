<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Signal Ghana Admin Login</title>
        @php
            $theme = array_merge([
                'background' => 'linear-gradient(160deg, #020617 0%, #1e3a8a 48%, #38bdf8 100%)',
                'surface' => '#0f172a',
                'card' => 'rgba(15, 23, 42, 0.72)',
                'text' => '#eff6ff',
                'muted' => '#bfdbfe',
                'accent' => '#fbbf24',
            ], $theme ?? []);
        @endphp
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen antialiased" style="background: {{ $theme['background'] }}; color: {{ $theme['text'] }};">

        <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">
            <div class="absolute inset-0 opacity-30" style="background: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.25), transparent 24%), radial-gradient(circle at 80% 10%, rgba(255,255,255,0.12), transparent 28%), radial-gradient(circle at 50% 80%, rgba(255,255,255,0.1), transparent 22%);"></div>

            <div class="relative w-full max-w-md rounded-4xl border border-white/15 bg-white/10 p-8 shadow-2xl backdrop-blur-xl">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Admin login</p>
                <h1 class="mt-2 text-4xl font-black text-white">Welcome back</h1>
                <p class="mt-3 text-white/75">Sign in to manage plans, orders, and messages.</p>

                @if ($errors->any())
                    <div class="mt-6 rounded-3xl border border-rose-200/30 bg-rose-500/20 p-4 text-sm text-white">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form class="mt-8 space-y-4" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div>
                        <label class="mb-2 block text-sm font-medium text-white/85" for="email">Email</label>
                        <input id="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="admin@signalghana.com">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-white/85" for="password">Password</label>
                        <input id="password" name="password" type="password" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="Your password">
                    </div>

                    <label class="flex items-center gap-3 text-sm text-white/80">
                        <input type="checkbox" name="remember" value="1" class="rounded border-white/20 bg-white/10">
                        Remember me
                    </label>

                    <button class="w-full rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5" type="submit">Sign in</button>
                </form>
            </div>
        </div>
    </body>
</html>