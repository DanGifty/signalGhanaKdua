@extends('admin.layout', ['title' => 'Signal Ghana Admin | Settings'])

@section('content')
    <section class="mx-auto max-w-2xl space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Settings</p>
            <h1 class="mt-2 text-4xl font-black text-white">Site settings</h1>
        </div>

        @if (session('success'))
            <div class="rounded-2xl border border-emerald-400/30 bg-emerald-500/20 px-5 py-4 text-sm font-medium text-white">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}" class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between gap-6">
                <div>
                    <h2 class="text-lg font-bold text-white">🎄 Christmas Mode</h2>
                    <p class="mt-1 text-sm text-white/65">
                        Switch the homepage to a festive Christmas theme with falling snow and holiday colors.
                    </p>
                </div>

                <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                    <input type="checkbox" name="christmas_mode" value="1" class="peer sr-only" {{ $christmasMode ? 'checked' : '' }}>
                    <div class="h-8 w-14 rounded-full bg-white/20 transition peer-checked:bg-emerald-500 relative after:absolute after:left-1 after:top-1 after:h-6 after:w-6 after:rounded-full after:bg-white after:transition after:content-[''] peer-checked:after:translate-x-6"></div>
                </label>
            </div>

            <button type="submit"
                    class="mt-6 rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-900 shadow transition hover:-translate-y-0.5 hover:shadow-lg">
                Save settings
            </button>
        </form>
    </section>
@endsection
