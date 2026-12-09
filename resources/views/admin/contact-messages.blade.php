@extends('admin.layout', ['title' => 'Signal Ghana Admin | Contact Messages'])

@section('content')
    <section class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Contact messages</p>
            <h1 class="mt-2 text-4xl font-black text-white">Inbox</h1>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($contactMessages as $message)
                <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-sm uppercase tracking-[0.24em] text-white/60">{{ $message->status }}</div>
                            <h2 class="mt-2 text-2xl font-bold text-white">{{ $message->name }}</h2>
                        </div>
                        <div class="text-right text-sm text-white/70">
                            <div>{{ $message->email ?? 'No email' }}</div>
                            <div>{{ $message->phone ?? 'No phone' }}</div>
                        </div>
                    </div>
                    <div class="mt-4 text-sm text-white/75">{{ $message->subject ?? 'No subject' }}</div>
                    <p class="mt-3 text-sm leading-7 text-white/80">{{ $message->message }}</p>
                    <a href="{{ route('admin.contact-messages.edit', $message) }}" class="mt-4 inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">Edit</a>
                </article>
            @empty
                <p class="text-white/70">No contact messages yet.</p>
            @endforelse
        </div>
    </section>
@endsection