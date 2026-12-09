@extends('admin.layout', ['title' => 'Signal Ghana Admin | Plans'])

@section('content')
    <section class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Plans</p>
                <h1 class="mt-2 text-4xl font-black text-white">Plan catalog</h1>
            </div>
            <a href="{{ route('admin.plans.create') }}" class="inline-flex rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-slate-950 shadow transition hover:-translate-y-0.5 hover:shadow-lg">+ Add plan</a>
        </div>

        @if (session('success'))
            <div class="rounded-2xl border border-emerald-400/30 bg-emerald-500/20 px-5 py-4 text-sm font-medium text-white">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($plans as $plan)
                <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                    <div class="flex items-center justify-between gap-4">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em]" style="background: {{ $plan->accent_color }}; color: white;">{{ $plan->badge }}</span>
                        <span class="text-sm text-white/70">#{{ $plan->sort_order }}</span>
                    </div>
                    <h2 class="mt-5 text-2xl font-bold text-white">{{ $plan->name }}</h2>
                    <p class="mt-1 text-sm text-white/75">{{ $plan->category }} • {{ $plan->data_allowance }} • {{ $plan->duration }}</p>
                    <div class="mt-5 text-4xl font-black text-white">GH₵ {{ $plan->price }}</div>
                    <ul class="mt-5 space-y-2 text-sm text-white/80">
                        @foreach ($plan->features ?? [] as $feature)
                            <li class="flex items-center gap-3"><span class="grid h-5 w-5 place-items-center rounded-full" style="background: {{ $plan->accent_color }}; color: white;">✓</span>{{ $feature }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('admin.plans.edit', $plan) }}" class="mt-6 inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">Edit plan</a>
                </article>
            @endforeach
        </div>
    </section>
@endsection