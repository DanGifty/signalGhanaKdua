<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Signal Ghana Admin' }}</title>

        @php
            $theme = array_merge([
                'surface' => '#0f172a',
                'card' => 'rgba(15, 23, 42, 0.72)',
                'text' => '#eff6ff',
                'muted' => '#bfdbfe',
                'accent' => '#fbbf24',
                'background' => 'linear-gradient(160deg, #0f172a 0%, #1d4ed8 45%, #0ea5e9 100%)',
            ], $theme ?? []);
        @endphp

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen antialiased" style="background: {{ $theme['background'] }}; color: {{ $theme['text'] }};">

        <div class="relative isolate overflow-hidden">
            <div class="absolute inset-0 opacity-25" style="background: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.22), transparent 25%), radial-gradient(circle at 80% 10%, rgba(255,255,255,0.12), transparent 28%), radial-gradient(circle at 50% 80%, rgba(255,255,255,0.1), transparent 22%);"></div>

            <div class="relative mx-auto min-h-screen max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                @php
                    $adminNavLinks = [
                        ['route' => 'admin.dashboard', 'label' => 'Overview', 'is' => 'admin.dashboard'],
                        ['route' => 'admin.plans', 'label' => 'Plans', 'is' => 'admin.plans'],
                        ['route' => 'admin.plans.create', 'label' => 'Add Plan', 'is' => 'admin.plans.create'],
                        ['route' => 'admin.vouchers.create', 'label' => 'Add Voucher', 'is' => 'admin.vouchers.*'],
                        ['route' => 'admin.voucher-orders', 'label' => 'Voucher Orders', 'is' => 'admin.voucher-orders*'],
                        ['route' => 'admin.contact-messages', 'label' => 'Contact Messages', 'is' => 'admin.contact-messages*'],
                        ['route' => 'admin.settings', 'label' => 'Settings', 'is' => 'admin.settings*'],
                        ['route' => 'home', 'label' => 'Site', 'is' => 'home'],
                    ];
                @endphp

                <header class="rounded-3xl border border-white/15 bg-white/10 px-5 py-4 shadow-2xl backdrop-blur-xl">
                    <div class="flex items-center justify-between gap-4">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-semibold tracking-wide text-white">
                            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/15 text-lg">AD</span>
                            <span>
                                <span class="block text-lg">Signal Ghana Admin</span>
                                <span class="block text-xs uppercase tracking-[0.28em] text-white/70">Dashboard</span>
                            </span>
                        </a>

                        <nav class="hidden items-center gap-1 text-sm font-medium text-white/80 lg:flex">
                            @foreach ($adminNavLinks as $link)
                                <a href="{{ route($link['route']) }}"
                                   class="rounded-full px-4 py-2 transition hover:bg-white/10 hover:text-white {{ request()->routeIs($link['is']) ? 'bg-white/15 text-white' : '' }}">
                                    {{ $link['label'] }}
                                </a>
                            @endforeach
                            @auth
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button class="rounded-full px-4 py-2 transition hover:bg-white/10 hover:text-white" type="submit">Logout</button>
                                </form>
                            @endauth
                        </nav>

                        <button id="admin-mobile-menu-btn"
                                type="button"
                                class="rounded-lg p-2 text-white/80 transition hover:bg-white/10 hover:text-white lg:hidden"
                                aria-label="Toggle menu"
                                aria-expanded="false">
                            <svg id="admin-icon-menu" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            <svg id="admin-icon-close" xmlns="http://www.w3.org/2000/svg" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <nav id="admin-mobile-menu" class="hidden mt-4 border-t border-white/10 pt-4 lg:hidden">
                        <div class="flex flex-col gap-1">
                            @foreach ($adminNavLinks as $link)
                                <a href="{{ route($link['route']) }}"
                                   class="rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-white/10 hover:text-white {{ request()->routeIs($link['is']) ? 'bg-white/15 text-white' : 'text-white/80' }}">
                                    {{ $link['label'] }}
                                </a>
                            @endforeach
                            @auth
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button class="w-full rounded-xl px-4 py-3 text-left text-sm font-medium text-white/80 transition hover:bg-white/10 hover:text-white" type="submit">Logout</button>
                                </form>
                            @endauth
                        </div>
                    </nav>
                </header>

                <main class="py-10">
                    @yield('content')
                </main>
            </div>
        </div>

        <script>
            (function () {
                var btn = document.getElementById('admin-mobile-menu-btn');
                var menu = document.getElementById('admin-mobile-menu');
                var iconMenu = document.getElementById('admin-icon-menu');
                var iconClose = document.getElementById('admin-icon-close');
                if (!btn || !menu) return;
                btn.addEventListener('click', function () {
                    var open = !menu.classList.contains('hidden');
                    menu.classList.toggle('hidden', open);
                    iconMenu.classList.toggle('hidden', !open);
                    iconClose.classList.toggle('hidden', open);
                    btn.setAttribute('aria-expanded', String(!open));
                });
            })();
        </script>
    </body>
</html>