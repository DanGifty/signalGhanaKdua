@extends('admin.layout', ['title' => 'Edit Voucher Order'])

@section('content')
    <section class="mx-auto max-w-3xl rounded-4xl border border-white/15 bg-white/10 p-8 shadow-2xl backdrop-blur-xl">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Edit voucher order</p>
        <h1 class="mt-2 text-4xl font-black text-white">{{ $voucherOrder->reference }}</h1>
        <p class="mt-2 text-white/75">{{ $voucherOrder->internetPlan?->name }} • GH₵ {{ $voucherOrder->total }}</p>

        <form class="mt-8 space-y-4" method="POST" action="{{ route('admin.voucher-orders.update', $voucherOrder) }}">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="full_name">Full name</label>
                    <input id="full_name" name="full_name" value="{{ old('full_name', $voucherOrder->full_name) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="email">Email</label>
                    <input id="email" name="email" value="{{ old('email', $voucherOrder->email) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="phone">Phone</label>
                    <input id="phone" name="phone" value="{{ old('phone', $voucherOrder->phone) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="payment_method">Payment method</label>
                    <select id="payment_method" name="payment_method" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                        <option value="mobile_money" @selected(old('payment_method', $voucherOrder->payment_method) === 'mobile_money')>Mobile Money</option>
                        <option value="card" @selected(old('payment_method', $voucherOrder->payment_method) === 'card')>Bank Card</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="voucher_code">Voucher code</label>
                    <input id="voucher_code" name="voucher_code" value="{{ old('voucher_code', $voucherOrder->voucher_code) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="status">Status</label>
                    <select id="status" name="status" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                        @foreach (['pending', 'processing', 'completed', 'failed', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $voucherOrder->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-white/85" for="notes">Notes</label>
                <textarea id="notes" name="notes" rows="5" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">{{ old('notes', $voucherOrder->notes) }}</textarea>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5" type="submit">Save changes</button>
                <a href="{{ route('admin.voucher-orders') }}" class="rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Cancel</a>
            </div>
        </form>
    </section>
@endsection