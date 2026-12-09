@extends('layouts.site', ['title' => $plan['name'] . ' | Signal Ghana'])

@section('content')
    <section class="grid gap-6 lg:grid-cols-[1.05fr_0.95fr] lg:items-start">
        <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl sm:p-8">
            <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em]" style="background: {{ $plan['accent_color'] }}; color: white;">{{ $plan['badge'] }}</span>
            <h1 class="mt-5 text-5xl font-black text-white">{{ $plan['name'] }}</h1>
            <p class="mt-3 text-lg text-white/80">{{ $plan['data_allowance'] }} • {{ $plan['duration'] }} • GH₵ {{ $plan['price'] }}</p>
            <p class="mt-6 max-w-2xl text-white/75">This package is part of the Signal Ghana collection and is ready for checkout with instant voucher delivery.</p>

            <ul class="mt-6 space-y-3 text-white/80">
                @foreach ($plan['features'] as $feature)
                    <li class="flex items-center gap-3">
                        <span class="grid h-5 w-5 place-items-center rounded-full" style="background: {{ $plan['accent_color'] }}; color: white;">✓</span>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>

            @if ($plan['has_active_voucher'])
                <a href="{{ route('voucher-orders.create', ['internetPlan' => $plan['slug']]) }}" class="mt-8 inline-flex rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5">Buy This Plan</a>
            @else
                <span class="mt-8 inline-flex cursor-not-allowed rounded-full bg-white/25 px-6 py-3 text-sm font-semibold text-white/80" aria-disabled="true">Unavailable</span>
            @endif
        </article>

        <aside class="rounded-4xl border border-white/15 bg-slate-950/20 p-6 shadow-2xl backdrop-blur-xl sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Other plans</p>
            <div class="mt-5 space-y-4">
                @foreach ($plans as $related)
                    <a href="{{ route('plans.show', ['internetPlan' => $related['slug']]) }}" class="block rounded-3xl border border-white/10 bg-white/10 p-4 transition hover:bg-white/15">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <div class="text-sm uppercase tracking-[0.24em] text-white/55">{{ $related['badge'] }}</div>
                                <div class="mt-1 text-lg font-semibold text-white">{{ $related['name'] }}</div>
                            </div>
                            <div class="text-right text-white">
                                <div class="text-xl font-black">GH₵ {{ $related['price'] }}</div>
                                <div class="text-sm text-white/70">{{ $related['duration'] }}</div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </aside>
    </section>
@endsection