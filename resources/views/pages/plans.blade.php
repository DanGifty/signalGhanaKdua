@extends('layouts.site', ['title' => 'Signal Ghana | Plans'])

@section('content')
    <section class="space-y-6">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Plans</p>
            <h1 class="mt-2 text-4xl font-black text-white">Different colors, same reliable service.</h1>
            <p class="mt-4 text-lg leading-8 text-white/80">Compare the full plan list and jump directly into the checkout flow for any package.</p>
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($plans as $plan)
                <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl" style="box-shadow: 0 18px 40px {{ $plan['accent_color'] }}20;">
                    <div class="flex items-center justify-between gap-4">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em]" style="background: {{ $plan['accent_color'] }}; color: white;">{{ $plan['badge'] }}</span>
                        <span class="text-sm text-white/70">{{ $plan['category'] }}</span>
                    </div>
                    <h2 class="mt-5 text-2xl font-bold text-white">{{ $plan['name'] }}</h2>
                    <p class="mt-1 text-sm text-white/75">{{ $plan['data_allowance'] }} • {{ $plan['duration'] }}</p>
                    <div class="mt-5 text-4xl font-black text-white">GH₵ {{ $plan['price'] }}</div>
                    <ul class="mt-5 space-y-2 text-sm text-white/80">
                        @foreach ($plan['features'] as $feature)
                            <li class="flex items-center gap-3">
                                <span class="grid h-5 w-5 place-items-center rounded-full" style="background: {{ $plan['accent_color'] }}; color: white;">✓</span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-6 flex gap-3">
                        <a href="{{ route('plans.show', ['internetPlan' => $plan['slug']]) }}" class="rounded-full border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Details</a>
                        @if ($plan['has_active_voucher'])
                            <a href="{{ route('voucher-orders.create', ['internetPlan' => $plan['slug']]) }}" class="rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5">Buy Now</a>
                        @else
                            <span class="rounded-full bg-white/25 px-5 py-3 text-sm font-semibold text-white/80" aria-disabled="true">Unavailable</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection