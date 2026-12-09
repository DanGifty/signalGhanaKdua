@extends('layouts.site', ['title' => 'Voucher Created | Signal Ghana'])

@section('content')
    <section class="mx-auto max-w-3xl rounded-4xl border border-white/15 bg-white/10 p-8 text-center shadow-2xl backdrop-blur-xl">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Order created</p>
        <h1 class="mt-3 text-4xl font-black text-white">Your voucher order is ready.</h1>
        <p class="mt-4 text-white/80">Reference {{ $order['reference'] }} • Voucher code {{ $order['voucher_code'] }}</p>

        <div class="mt-8 grid gap-4 text-left sm:grid-cols-2">
            <div class="rounded-3xl border border-white/15 bg-slate-950/20 p-5">
                <div class="text-sm text-white/60">Plan</div>
                <div class="mt-1 text-xl font-semibold text-white">{{ $order['internet_plan']['name'] }}</div>
            </div>
            <div class="rounded-3xl border border-white/15 bg-slate-950/20 p-5">
                <div class="text-sm text-white/60">Total</div>
                <div class="mt-1 text-xl font-semibold text-white">GH₵ {{ $order['total'] }}</div>
            </div>
            <div class="rounded-3xl border border-white/15 bg-slate-950/20 p-5">
                <div class="text-sm text-white/60">Name</div>
                <div class="mt-1 text-xl font-semibold text-white">{{ $order['full_name'] }}</div>
            </div>
            <div class="rounded-3xl border border-white/15 bg-slate-950/20 p-5">
                <div class="text-sm text-white/60">Status</div>
                <div class="mt-1 text-xl font-semibold text-white">{{ $order['status'] }}</div>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('plans.index') }}" class="rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5">View Plans</a>
            <a href="{{ route('home') }}" class="rounded-full border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Back to Home</a>
        </div>
    </section>
@endsection