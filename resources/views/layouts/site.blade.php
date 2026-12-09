<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name', 'Signal Ghana') }}</title>
    <meta name="description" content="{{ $description ?? 'Signal Ghana — buy fast, reliable internet vouchers instantly. Plans for homes, students, and businesses across Ghana.' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="{{ $title ?? config('app.name', 'Signal Ghana') }}">
    <meta property="og:description" content="{{ $description ?? 'Buy fast, reliable internet vouchers instantly. Plans for homes, students, and businesses across Ghana.' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('css')
</head>
<body class="min-h-screen antialiased" style="background: {{ $theme['background'] ?? 'linear-gradient(160deg, #05221a 0%, #0f766e 52%, #14b8a6 100%)' }};">

    <header class="sticky top-0 z-50 border-b border-white/10 bg-black/25 backdrop-blur-xl">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex h-16 items-center justify-between gap-6">

                <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-white">
                    Signal Ghana - Koforidua
                </a>

                <nav class="hidden items-center gap-1 sm:flex">
                    <a href="{{ route('home') }}"
                       class="rounded-full px-4 py-2.5 text-sm font-medium transition hover:bg-white/10 hover:text-white {{ request()->routeIs('home') ? 'bg-white/10 text-white' : 'text-white/75' }}">
                        Home
                    </a>
                    <a href="{{ route('plans.index') }}"
                       class="rounded-full px-4 py-2.5 text-sm font-medium transition hover:bg-white/10 hover:text-white {{ request()->routeIs('plans.*') ? 'bg-white/10 text-white' : 'text-white/75' }}">
                        Plans
                    </a>
                    <a href="{{ route('contact.create') }}"
                       class="rounded-full px-4 py-2.5 text-sm font-medium transition hover:bg-white/10 hover:text-white {{ request()->routeIs('contact.*') ? 'bg-white/10 text-white' : 'text-white/75' }}">
                        Contact
                    </a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('voucher-orders.create') }}"
                       class="rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 shadow transition hover:-translate-y-0.5 hover:shadow-lg sm:px-5 sm:py-2 sm:text-sm">
                        Buy Voucher
                    </a>
                    <button id="mobile-menu-btn"
                            type="button"
                            class="rounded-lg p-2 text-white/70 transition hover:bg-white/10 hover:text-white sm:hidden"
                            aria-label="Toggle menu"
                            aria-expanded="false">
                        <svg id="icon-menu" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg id="icon-close" xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

            </div>

            <nav id="mobile-menu" class="hidden border-t border-white/10 py-3 sm:hidden">
                <div class="flex flex-col gap-1 pb-2">
                    <a href="{{ route('home') }}"
                       class="rounded-xl px-4 py-3 text-sm font-medium text-white/80 transition hover:bg-white/10 hover:text-white">
                        Home
                    </a>
                    <a href="{{ route('plans.index') }}"
                       class="rounded-xl px-4 py-3 text-sm font-medium text-white/80 transition hover:bg-white/10 hover:text-white">
                        Plans
                    </a>
                    <a href="{{ route('voucher-orders.create') }}"
                       class="rounded-xl px-4 py-3 text-sm font-medium text-white/80 transition hover:bg-white/10 hover:text-white">
                        Buy Voucher
                    </a>
                    <a href="{{ route('contact.create') }}"
                       class="rounded-xl px-4 py-3 text-sm font-medium text-white/80 transition hover:bg-white/10 hover:text-white">
                        Contact
                    </a>
                </div>
            </nav>
        </div>
    </header>

    @if (session('success'))
        <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6">
            <div class="rounded-2xl border border-emerald-400/30 bg-emerald-500/20 px-5 py-4 text-sm font-medium text-white backdrop-blur">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12">
        @yield('content')
    </main>

    <footer class="mt-8 border-t border-white/10 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                <p class="text-sm text-white/50">© {{ date('Y') }} Signal Ghana. Fast, reliable internet for all Ghanaians.</p>
                <nav class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm text-white/50">
                    <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                    <a href="{{ route('plans.index') }}" class="transition hover:text-white">Plans</a>
                    <a href="{{ route('voucher-orders.create') }}" class="transition hover:text-white">Buy Voucher</a>
                    <a href="{{ route('contact.create') }}" class="transition hover:text-white">Contact</a>
                </nav>
            </div>
        </div>
    </footer>

    {{-- Fixed WhatsApp floating button with pulse rings --}}
    <style>
        .wa-pulse::before,
        .wa-pulse::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            background: #25D366;
            animation: wa-ripple 2.2s ease-out infinite;
        }
        .wa-pulse::after {
            animation-delay: 1.1s;
        }
        @keyframes wa-ripple {
            0%   { transform: scale(1);   opacity: .55; }
            100% { transform: scale(2);   opacity: 0;   }
        }
        .wa-btn { transition: transform .2s ease, box-shadow .2s ease; }
        .wa-btn:hover { transform: scale(1.1); box-shadow: 0 8px 32px #25D36680; }
    </style>

    <div class="fixed bottom-6 right-6 z-50">
        {{-- Tooltip --}}
        <div class="wa-tooltip pointer-events-none absolute bottom-full right-0 mb-3 flex items-center gap-2 rounded-2xl bg-white px-4 py-2.5 shadow-xl opacity-0 transition-opacity duration-200 whitespace-nowrap"
             style="min-width:max-content;">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-[#25D366]" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            <span class="text-sm font-semibold text-slate-800">Chat on WhatsApp</span>
            {{-- Arrow pointing down --}}
            <span class="absolute -bottom-1.5 right-5 h-3 w-3 rotate-45 bg-white shadow-sm"></span>
        </div>

        {{-- Button with pulse rings --}}
        <a href="https://wa.me/233505576038"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Chat with us on WhatsApp"
           class="wa-btn wa-pulse relative flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] shadow-[0_4px_20px_#25D36650]"
           id="wa-float-btn">
            <svg xmlns="http://www.w3.org/2000/svg" class="relative z-10 h-7 w-7" viewBox="0 0 24 24" fill="white">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </a>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('wa-float-btn');
            if (!btn) return;
            var tooltip = btn.parentElement.querySelector('.wa-tooltip');
            btn.addEventListener('mouseenter', function () { tooltip.style.opacity = '1'; });
            btn.addEventListener('mouseleave', function () { tooltip.style.opacity = '0'; });
        })();
    </script>

    @stack('scripts')

    <script>
        (function () {
            var btn = document.getElementById('mobile-menu-btn');
            var menu = document.getElementById('mobile-menu');
            var iconMenu = document.getElementById('icon-menu');
            var iconClose = document.getElementById('icon-close');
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
