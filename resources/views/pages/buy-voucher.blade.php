@extends('layouts.site', ['title' => 'Buy Voucher | Signal Ghana'])

@section('content')
    <section class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
        <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Checkout</p>
            <h1 class="mt-2 text-4xl font-black text-white">Buy a voucher for {{ $plan['name'] }}</h1>
            <p class="mt-3 text-white/80">GH₵ {{ $plan['price'] }} • {{ $plan['data_allowance'] }} • {{ $plan['duration'] }}</p>

            @if (session('error'))
                <div class="mt-6 rounded-3xl border border-red-700 bg-red-600 px-5 py-4 text-sm font-medium text-white">
                    {{ session('error') }}
                </div>
            @endif

            @unless ($plan['has_active_voucher'])
                <div class="mt-6 rounded-3xl border border-red-700 bg-red-600 px-5 py-4 text-sm font-medium text-white">
                    This package is currently out of stock. Please choose another package.
                </div>
            @endunless

            <form class="mt-8 space-y-4" method="POST" action="{{ route('voucher-payment') }}">
                @csrf
                <input type="hidden" name="internet_plan_id" value="{{ $plan['id'] }}">

                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="full_name">Full name</label>
                    <input id="full_name" name="full_name" value="{{ old('full_name') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="Your full name">
                    @error('full_name')<p class="mt-2 text-sm text-amber-200">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-white/85" for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="you@example.com" >
                        @error('email')<p class="mt-2 text-sm text-amber-200">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-white/85" for="phone">Phone</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="024 000 0000">
                        @error('phone')<p class="mt-2 text-sm text-amber-200">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="payment_method">Payment method</label>
                    <div class="relative">
                        <select id="payment_method" name="payment_method"
                                class="w-full appearance-none rounded-2xl border border-white/15 bg-white/15 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                            <option class="bg-slate-800 text-white" value="mobile_money" @selected(old('payment_method') === 'mobile_money')>Mobile Money</option>
                            <option class="bg-slate-800 text-white" value="card" @selected(old('payment_method') === 'card')>Bank Card</option>
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-white/60">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </div>
                    @error('payment_method')<p class="mt-2 text-sm text-amber-200">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="4" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="Optional notes for your order">{{ old('notes') }}</textarea>
                    @error('notes')<p class="mt-2 text-sm text-amber-200">{{ $message }}</p>@enderror
                </div>

                <button class="w-full rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 shadow transition hover:-translate-y-0.5 hover:shadow-lg disabled:cursor-not-allowed disabled:bg-white/25 disabled:text-white/60 disabled:hover:-translate-y-0 sm:w-auto"
                        type="submit"
                        @disabled(! $plan['has_active_voucher'])>
                    {{ $plan['has_active_voucher'] ? 'Create Order →' : 'Unavailable' }}
                </button>
            </form>
        </article>

        <aside class="space-y-6">
            <div class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl sm:p-8">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Selected plan</p>
                <h2 class="mt-2 text-3xl font-black text-white">{{ $plan['name'] }}</h2>
                <p class="mt-3 text-white/75">{{ $plan['category'] }} • {{ $plan['data_allowance'] }} • {{ $plan['duration'] }}</p>
                <div class="mt-5 text-5xl font-black text-white">GH₵ {{ $plan['price'] }}</div>
                <ul class="mt-5 space-y-2 text-sm text-white/80">
                    @foreach ($plan['features'] as $feature)
                        <li class="flex items-center gap-3"><span class="grid h-5 w-5 place-items-center rounded-full" style="background: {{ $plan['accent_color'] }}; color: white;">✓</span>{{ $feature }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-4xl border border-white/15 bg-slate-950/20 p-6 shadow-2xl backdrop-blur-xl sm:p-8">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Other plans</p>
                <div class="mt-5 grid gap-3">
                    @foreach ($plans as $otherPlan)
                        <a href="{{ route('voucher-orders.create', ['internetPlan' => $otherPlan['slug']]) }}" class="rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-white transition hover:bg-white/15">
                            <div class="flex items-center justify-between gap-4">
                                <span>{{ $otherPlan['name'] }}</span>
                                <span>GH₵ {{ $otherPlan['price'] }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </section>
@endsection