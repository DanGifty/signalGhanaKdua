@extends('admin.layout', ['title' => 'Edit Contact Message'])

@section('content')
    <section class="mx-auto max-w-3xl rounded-4xl border border-white/15 bg-white/10 p-8 shadow-2xl backdrop-blur-xl">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Edit contact message</p>
        <h1 class="mt-2 text-4xl font-black text-white">{{ $contactMessage->name }}</h1>

        <form class="mt-8 space-y-4" method="POST" action="{{ route('admin.contact-messages.update', $contactMessage) }}">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="name">Name</label>
                    <input id="name" name="name" value="{{ old('name', $contactMessage->name) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="email">Email</label>
                    <input id="email" name="email" value="{{ old('email', $contactMessage->email) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="phone">Phone</label>
                    <input id="phone" name="phone" value="{{ old('phone', $contactMessage->phone) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="status">Status</label>
                    <select id="status" name="status" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                        @foreach (['new', 'read', 'archived'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $contactMessage->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-white/85" for="subject">Subject</label>
                <input id="subject" name="subject" value="{{ old('subject', $contactMessage->subject) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-white/85" for="source_page">Source page</label>
                <input id="source_page" name="source_page" value="{{ old('source_page', $contactMessage->source_page) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-white/85" for="message">Message</label>
                <textarea id="message" name="message" rows="6" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">{{ old('message', $contactMessage->message) }}</textarea>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5" type="submit">Save changes</button>
                <a href="{{ route('admin.contact-messages') }}" class="rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Cancel</a>
            </div>
        </form>
    </section>
@endsection