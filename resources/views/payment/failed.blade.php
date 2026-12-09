@extends('layouts.site', ['title' => 'Signal Ghana | Fast Community Internet'])

@section('content')
	<section class="mx-auto max-w-3xl rounded-4xl border border-white/15 bg-white/10 p-8 shadow-2xl backdrop-blur-xl">
		<p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Payment</p>
		<h1 class="mt-2 text-4xl font-black text-white">Payment Failed</h1>
		<p class="mt-4 text-white/80">We could not complete your payment. You can try again or pick another package.</p>

		<div class="mt-6 rounded-3xl border border-red-700 bg-red-600 px-5 py-4 text-sm font-medium text-white">
			{{ session('error', 'Your payment did not go through. Please try again.') }}
		</div>

		<div class="mt-8 grid gap-4 sm:grid-cols-2">
			<a
				href="{{ route('voucher-orders.create') }}"
				class="inline-flex justify-center rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5"
			>
				Try Again
			</a>
			<a
				href="{{ route('plans.index') }}"
				class="inline-flex justify-center rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/15"
			>
				Choose Another Plan
			</a>
		</div>

		<a href="{{ route('home') }}" class="mt-6 inline-flex text-sm font-semibold text-white/80 transition hover:text-white">Return to home</a>
	</section>
@endsection