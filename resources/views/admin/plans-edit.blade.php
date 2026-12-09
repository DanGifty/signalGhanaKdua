@extends('admin.layout', ['title' => 'Edit Plan'])

@section('content')
    <section class="mx-auto max-w-3xl rounded-4xl border border-white/15 bg-white/10 p-8 shadow-2xl backdrop-blur-xl">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Edit plan</p>
        <h1 class="mt-2 text-4xl font-black text-white">{{ $plan->name }}</h1>

        <form class="mt-8 space-y-4" method="POST" action="{{ route('admin.plans.update', $plan) }}">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="name">Name</label>
                    <input id="name" name="name" value="{{ old('name', $plan->name) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="slug">Slug</label>
                    <input id="slug" name="slug" value="{{ old('slug', $plan->slug) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="badge">Badge</label>
                    <input id="badge" name="badge" value="{{ old('badge', $plan->badge) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="category">Category</label>
                    <input id="category" name="category" value="{{ old('category', $plan->category) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="price">Price</label>
                    <input id="price" name="price" value="{{ old('price', $plan->price) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="data_allowance">Data allowance</label>
                    <input id="data_allowance" name="data_allowance" value="{{ old('data_allowance', $plan->data_allowance) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="duration">Duration</label>
                    <input id="duration" name="duration" value="{{ old('duration', $plan->duration) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-white/85" for="features">Features, comma separated</label>
                <textarea id="features" name="features" rows="4" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">{{ old('features', implode(', ', $plan->features ?? [])) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="accent_color">Accent color</label>
                    <input id="accent_color" name="accent_color" value="{{ old('accent_color', $plan->accent_color) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="sort_order">Sort order</label>
                    <input id="sort_order" name="sort_order" value="{{ old('sort_order', $plan->sort_order) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div class="flex items-end">
                    <label class="flex items-center gap-3 text-sm text-white/80">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $plan->is_featured)) class="rounded border-white/20 bg-white/10">
                        Featured plan
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5" type="submit">Save changes</button>
                <a href="{{ route('admin.plans') }}" class="rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Cancel</a>
            </div>
        </form>
    </section>
@endsection