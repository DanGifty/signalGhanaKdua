@extends('admin.layout', ['title' => 'Signal Ghana Admin Dashboard'])

@section('content')
    <section class="space-y-6">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Overview</p>
            <h1 class="mt-2 text-2xl font-black text-white">Admin dashboard for plans, orders, and messages.</h1>
            <p class="mt-4 text-lg leading-8 text-white/80">A single place to monitor the Signal Ghana catalog and customer activity.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($stats as $stat)
                <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                    <div class="text-sm uppercase tracking-[0.24em] text-white/60">{{ $stat['label'] }}</div>
                    <div class="mt-2 text-4xl font-black text-white">{{ $stat['value'] }}</div>
                </article>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl xl:col-span-2">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Recent orders</p>
                        <h2 class="mt-2 text-2xl font-bold text-white">Latest voucher orders</h2>
                    </div>
                    <a href="{{ route('admin.voucher-orders') }}" class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">View all</a>
                </div>

                <div class="mt-6 space-y-3">
                    @forelse ($voucherOrders as $order)
                        <div class="rounded-3xl border border-white/10 bg-slate-950/20 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="font-semibold text-white">{{ $order->full_name }}</div>
                                    <div class="text-sm text-white/70">{{ $order->reference }} • {{ $order->internetPlan?->name }}</div>
                                </div>
                                <div class="text-right text-white">
                                    <div class="font-black">GH₵ {{ $order->total }}</div>
                                    <div class="text-sm text-white/70">{{ $order->status }}</div>
                                    <a href="{{ route('admin.voucher-orders.edit', $order) }}" class="mt-2 inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-white transition hover:bg-white/15">Edit</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-white/70">No voucher orders yet.</p>
                    @endforelse
                </div>
            </article>

            <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Quick actions</p>
                <div class="mt-5 space-y-3">
                    <a href="{{ route('admin.vouchers.create') }}" class="block rounded-3xl border border-white/10 bg-white/10 px-4 py-3 text-white transition hover:bg-white/15">Add voucher</a>
                    <a href="{{ route('admin.plans') }}" class="block rounded-3xl border border-white/10 bg-white/10 px-4 py-3 text-white transition hover:bg-white/15">Manage plans</a>
                    <a href="{{ route('admin.voucher-orders') }}" class="block rounded-3xl border border-white/10 bg-white/10 px-4 py-3 text-white transition hover:bg-white/15">Review orders</a>
                    <a href="{{ route('admin.contact-messages') }}" class="block rounded-3xl border border-white/10 bg-white/10 px-4 py-3 text-white transition hover:bg-white/15">Read messages</a>
                </div>
            </article>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Plans</p>
                <div class="mt-5 space-y-3">
                    @foreach ($plans->take(4) as $plan)
                        <div class="rounded-3xl border border-white/10 bg-slate-950/20 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-semibold text-white">{{ $plan->name }}</div>
                                    <div class="text-sm text-white/70">{{ $plan->category }} • {{ $plan->duration }}</div>
                                </div>
                                <div class="text-right text-white">
                                    <div class="font-black">GH₵ {{ $plan->price }}</div>
                                    <div class="text-sm text-white/70">{{ $plan->badge }}</div>
                                    <a href="{{ route('admin.plans.edit', $plan) }}" class="mt-2 inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-white transition hover:bg-white/15">Edit</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Messages</p>
                <div class="mt-5 space-y-3">
                    @forelse ($contactMessages as $message)
                        <div class="rounded-3xl border border-white/10 bg-slate-950/20 p-4">
                            <div class="font-semibold text-white">{{ $message->name }}</div>
                            <div class="text-sm text-white/70">{{ $message->subject ?? 'No subject' }}</div>
                            <p class="mt-2 text-sm leading-7 text-white/75">{{ \Illuminate\Support\Str::limit($message->message, 120) }}</p>
                            <a href="{{ route('admin.contact-messages.edit', $message) }}" class="mt-3 inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-white transition hover:bg-white/15">Edit</a>
                        </div>
                    @empty
                        <p class="text-white/70">No contact messages yet.</p>
                    @endforelse
                </div>
            </article>
        </div>
    </section>
@endsection