@extends('layouts.site', ['title' => 'Signal Ghana | Fast Community Internet'])

@section('content')

    @if ($christmasMode ?? false)
        <style>
            .snowfall { position: fixed; inset: 0; z-index: 30; pointer-events: none; overflow: hidden; }
            .snowflake {
                position: absolute;
                top: -10%;
                color: #fff;
                opacity: 0.85;
                animation-name: snow-fall;
                animation-timing-function: linear;
                animation-iteration-count: infinite;
            }
            @keyframes snow-fall {
                0%   { transform: translateY(0) translateX(0); }
                50%  { transform: translateY(55vh) translateX(12px); }
                100% { transform: translateY(110vh) translateX(-8px); }
            }
        </style>
        <div class="snowfall" aria-hidden="true">
            @for ($i = 0; $i < 40; $i++)
                <span class="snowflake"
                      style="left: {{ rand(0, 100) }}%;
                             font-size: {{ rand(10, 22) }}px;
                             animation-duration: {{ rand(8, 18) }}s;
                             animation-delay: -{{ rand(0, 18) }}s;">❄</span>
            @endfor
        </div>
    @endif

    {{-- ═══════════════ HERO ═══════════════ --}}
    <section class="py-10 text-center sm:py-16">
        <span class="inline-block rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.3em] text-white/80 backdrop-blur">
            @if ($christmasMode ?? false)
                🎄 Merry Christmas · Fast Community Internet · Ghana
            @else
                Fast Community Internet · Ghana
            @endif
        </span>

        <h1 class="mx-auto mt-6 max-w-4xl text-4xl font-black leading-[1.1] text-white sm:text-5xl lg:text-6xl">
            @if ($christmasMode ?? false)
                🎅 Reliable internet for homes, students&nbsp;&amp;&nbsp;businesses
            @else
                Reliable internet for homes, students&nbsp;&amp;&nbsp;businesses
            @endif
        </h1>

        <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-white/75 sm:text-xl">
            Pay quickly, receive your access code instantly, and stay connected with plans built for every budget.
        </p>

        <div class="mt-10 flex flex-wrap justify-center gap-4">
            <a href="{{ route('voucher-orders.create') }}"
               class="rounded-full bg-white px-8 py-4 text-base font-semibold text-slate-900 shadow-xl transition hover:-translate-y-0.5 hover:shadow-2xl">
                Buy a Voucher →
            </a>
            <a href="{{ route('plans.index') }}"
               class="rounded-full border border-white/25 bg-white/10 px-8 py-4 text-base font-semibold text-white backdrop-blur transition hover:bg-white/15">
                View Plans
            </a>
        </div>

        <div class="mx-auto mt-14 grid max-w-lg grid-cols-3 gap-4 sm:max-w-2xl sm:gap-6">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-center backdrop-blur">
                <div class="text-3xl font-black text-white">{{ count($plans) }}+</div>
                <div class="mt-1 text-xs font-medium text-white/55">Active plans</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-center backdrop-blur">
                <div class="text-3xl font-black text-white">24/7</div>
                <div class="mt-1 text-xs font-medium text-white/55">Support</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 text-center backdrop-blur">
                <div class="text-3xl font-black text-white">SMS</div>
                <div class="mt-1 text-xs font-medium text-white/55">Instant delivery</div>
            </div>
        </div>
    </section>

    {{-- ═══════════════ HOW IT WORKS ═══════════════ --}}
    <section class="mt-16 sm:mt-24">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/55">How it works</p>
            <h2 class="mt-3 text-2xl font-black text-white">Get connected in 4 simple steps</h2>
            <p class="mt-3 text-white/65">A smooth process from selecting a plan to going online.</p>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($steps as $step)
                <article class="rounded-3xl border border-white/15 bg-white/10 p-6 shadow-xl backdrop-blur-xl">
                    <div class="mb-5 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white text-sm font-black text-slate-900 shadow">
                        {{ $step['number'] }}
                    </div>
                    <h3 class="text-lg font-bold text-white">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/65">{{ $step['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ═══════════════ PLANS PREVIEW ═══════════════ --}}
    <section class="mt-16 sm:mt-24">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/55">Plans</p>
                <h2 class="mt-3 text-4xl font-black text-white">Choose your internet plan</h2>
                <p class="mt-2 text-white/65">Packages for every need and budget.</p>
            </div>
            <a href="{{ route('plans.index') }}"
               class="inline-flex shrink-0 items-center gap-1 rounded-full border border-white/20 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/15">
                View all plans →
            </a>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach (array_slice($plans, 0, 6) as $plan)
                <article class="flex flex-col rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl"
                         style="box-shadow: 0 20px 44px {{ $plan['accent_color'] }}22;">
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em]"
                              style="background: {{ $plan['accent_color'] }}; color: #fff;">{{ $plan['badge'] }}</span>
                        <span class="text-xs text-white/55">{{ $plan['category'] }}</span>
                    </div>

                    <h3 class="mt-5 text-2xl font-bold text-white">{{ $plan['name'] }}</h3>
                    <p class="mt-1 text-sm text-white/65">{{ $plan['data_allowance'] }} · {{ $plan['duration'] }}</p>

                    <div class="mt-4 text-4xl font-black text-white">
                        GH₵&thinsp;{{ $plan['price'] }}
                    </div>

                    <ul class="mt-5 grow space-y-2 text-sm text-white/75">
                        @foreach ($plan['features'] as $feature)
                            <li class="flex items-center gap-3">
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full text-[10px] font-bold"
                                      style="background: {{ $plan['accent_color'] }}; color: #fff;">✓</span>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-6 flex gap-3">
                        <a href="{{ route('plans.show', ['internetPlan' => $plan['slug']]) }}"
                           class="rounded-full border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                            Details
                        </a>
                        @if ($plan['has_active_voucher'])
                            <a href="{{ route('voucher-orders.create', ['internetPlan' => $plan['slug']]) }}"
                               class="rounded-full bg-white px-4 py-2.5 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5">
                                Buy Now
                            </a>
                        @else
                            <span class="rounded-full bg-white/15 px-4 py-2.5 text-sm font-semibold text-white/50"
                                  aria-disabled="true">
                                Unavailable
                            </span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ═══════════════ WHY CHOOSE US ═══════════════ --}}
    <section class="mt-16 sm:mt-24">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/55">Why choose us</p>
            <h2 class="mt-3 text-2xl font-black text-white">Built for reliability and instant delivery</h2>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($highlights as $highlight)
                <article class="rounded-3xl border border-white/15 bg-white/10 p-6 shadow-xl backdrop-blur-xl">
                    <div class="text-4xl">{{ $highlight['icon'] }}</div>
                    <h3 class="mt-4 text-lg font-bold text-white">{{ $highlight['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/65">{{ $highlight['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ═══════════════ CONTACT CTA ═══════════════ --}}
    <section class="mt-16 sm:mt-24">
        <div class="overflow-hidden rounded-4xl border border-white/15 bg-white/10 shadow-2xl backdrop-blur-xl">
            <div class="grid lg:grid-cols-2">
                <div class="p-8 sm:p-12">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/55">Get in touch</p>
                    <h2 class="mt-3 text-3xl font-black text-white sm:text-4xl">Need help or have questions?</h2>
                    <p class="mt-4 text-sm text-white/65">Densuano-Koforidua, Ghana · +233 505 576 038 · info@signalghana.com</p>

                    <ul class="mt-6 space-y-3 text-sm text-white/80">
                        <li class="flex items-center gap-3">
                            <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-500 text-[10px] font-bold text-white">✓</span>
                            Instant voucher delivery after payment
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-500 text-[10px] font-bold text-white">✓</span>
                            Plans for homes, commuters, and businesses
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-500 text-[10px] font-bold text-white">✓</span>
                            Support reachable from any device
                        </li>
                    </ul>

                    <a href="{{ route('contact.create') }}"
                       class="mt-8 inline-flex rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 shadow transition hover:-translate-y-0.5 hover:shadow-lg">
                        Send us a message →
                    </a>
                </div>

                <div class="flex items-center justify-center border-t border-white/10 bg-white/5 p-8 sm:p-12 lg:border-l lg:border-t-0">
                    <div class="text-center">
                        <div class="text-5xl">📶</div>
                        <h3 class="mt-6 text-2xl font-bold text-white">Need help choosing a plan?</h3>
                        <p class="mt-3 text-sm leading-relaxed text-white/65">
                            Our team can recommend the right package for your speed and budget.
                        </p>
                        <a href="{{ route('plans.index') }}"
                           class="mt-6 inline-flex rounded-full border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                            Compare all plans
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════ WHATSAPP ═══════════════ --}}
@endsection
