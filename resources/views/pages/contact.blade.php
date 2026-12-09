@extends('layouts.site', ['title' => 'Contact Signal Ghana'])

@section('content')
    <section class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
        <article class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Contact</p>
            <h1 class="mt-2 text-4xl font-black text-white">Let us know what you need.</h1>
            <p class="mt-4 text-white/80">Use this page for support, partnerships, and coverage questions.</p>

            <form class="mt-8 space-y-4" method="POST" action="{{ route('contact.store') }}">
                @csrf
                <input type="hidden" name="source_page" value="contact">

                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="name">Full name</label>
                    <input id="name" name="name" value="{{ old('name') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="Your full name">
                    @error('name')<p class="mt-2 text-sm text-amber-200">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-white/85" for="email">Email</label>
                        <input id="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="Optional">
                        @error('email')<p class="mt-2 text-sm text-amber-200">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-white/85" for="phone">Phone</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="Optional">
                        @error('phone')<p class="mt-2 text-sm text-amber-200">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="subject">Subject</label>
                    <input id="subject" name="subject" value="{{ old('subject') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="Optional">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-white/85" for="message">Message</label>
                    <textarea id="message" name="message" rows="5" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/45 focus:border-white/35 focus:outline-none" placeholder="How can we help?">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-2 text-sm text-amber-200">{{ $message }}</p>@enderror
                </div>

                <button class="w-full rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 shadow transition hover:-translate-y-0.5 hover:shadow-lg sm:w-auto" type="submit">
                    Send Message →
                </button>
            </form>
        </article>

        <aside class="space-y-6">
            <div class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl sm:p-8">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Contact information</p>
                <div class="mt-5 space-y-5 text-white/80">
                    <div>
                        <div class="text-sm uppercase tracking-[0.24em] text-white/55">Office</div>
                        <div class="mt-1 text-lg text-white">Densuano-Koforidua, Ghana</div>
                    </div>
                    <div>
                        <div class="text-sm uppercase tracking-[0.24em] text-white/55">Phone</div>
                        <div class="mt-1 text-lg text-white">+233 505 576 038</div>
                    </div>
                    <div>
                        <div class="text-sm uppercase tracking-[0.24em] text-white/55">Email</div>
                        <div class="mt-1 text-lg text-white">info@signalghana.com</div>
                    </div>
                </div>
            </div>

            <div class="rounded-4xl border border-white/15 bg-slate-950/20 p-6 shadow-2xl backdrop-blur-xl sm:p-8">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Need a voucher?</p>
                <p class="mt-4 text-white/80">Go straight to the checkout page and create a voucher order for the plan you want.</p>
                <a href="{{ route('voucher-orders.create') }}" class="mt-6 inline-flex rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5">Buy voucher</a>
            </div>
        </aside>
    </section>
@endsection