@extends('admin.layout', ['title' => 'Signal Ghana Admin | Voucher Orders'])

@section('content')
    <section class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Voucher orders</p>
            <h1 class="mt-2 text-4xl font-black text-white">Order queue</h1>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($voucherOrders as $order)
                <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm uppercase tracking-[0.24em] text-white/60">{{ $order->reference }}</div>
                            <h2 class="mt-2 text-xl font-bold text-white">{{ $order->full_name }}</h2>
                        </div>
                        <span class="shrink-0 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-white">{{ $order->status }}</span>
                    </div>

                    <p class="mt-3 text-sm text-white/75">{{ $order->internetPlan?->name ?? 'No plan' }}</p>

                    <div class="mt-4 text-3xl font-black text-white">GH₵ {{ $order->total }}</div>

                    <a href="{{ route('admin.voucher-orders.edit', $order) }}" class="mt-5 inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">Edit order</a>
                </article>
            @empty
                <p class="text-white/70">No voucher orders yet.</p>
            @endforelse
        </div>
    </section>
@endsection
