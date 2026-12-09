@extends('layouts.site', ['title' => 'Signal Ghana | Fast Community Internet'])

@section('content')
    <section class="mx-auto max-w-3xl rounded-4xl border border-white/15 bg-white/10 p-8 shadow-2xl backdrop-blur-xl">
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Payment</p>
        <h1 class="mt-2 text-4xl font-black text-white">Payment Successful</h1>
        <p class="mt-4 text-white/80">Your payment has been successfully processed. Thank you for your purchase.</p>

        <div class="mt-8 grid gap-3 rounded-3xl border border-white/10 bg-slate-950/20 p-5 text-white/90 sm:grid-cols-2">
            {{-- <div>
                <p class="text-xs uppercase tracking-[0.24em] text-white/60">Reference</p>
                <p class="mt-1 font-semibold">{{ $payment->reference }}</p>
            </div> --}}
            <div>
                <p class="text-xs uppercase tracking-[0.24em] text-white/60">Voucher Code</p>
                <p class="mt-1 font-semibold" id="my_code">{{ $payment->voucher_code ?? 'Pending assignment' }}</p>
                <div class="mt-3 flex items-center gap-3">
                    <button
                        type="button"
                        onclick="copyVoucherCode()"
                        class="rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/20"
                    >
                        Copy Voucher
                    </button>
                    <span id="copy_status" class="text-xs text-white/75" aria-live="polite"></span>
                </div>
            </div>
            {{-- <div>
                <p class="text-xs uppercase tracking-[0.24em] text-white/60">Customer</p>
                <p class="mt-1 font-semibold">{{ $payment->full_name }}</p>
            </div> --}}
            {{-- <div>
                <p class="text-xs uppercase tracking-[0.24em] text-white/60">Amount</p>
                <p class="mt-1 font-semibold">GH₵ {{ number_format((float) $payment->total, 2) }}</p>
            </div> --}}
        </div>

        <a href="{{ route('home') }}" class="mt-8 inline-flex rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5">Back to home</a>
    </section>

    <script>
        async function copyVoucherCode() {
            const codeElement = document.getElementById('my_code');
            const statusElement = document.getElementById('copy_status');
            const code = codeElement ? codeElement.textContent.trim() : '';

            if (!code || code === 'Pending assignment') {
                statusElement.textContent = 'No voucher code available yet.';
                return;
            }

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(code);
                } else {
                    const tempInput = document.createElement('textarea');
                    tempInput.value = code;
                    tempInput.style.position = 'fixed';
                    tempInput.style.left = '-9999px';
                    document.body.appendChild(tempInput);
                    tempInput.focus();
                    tempInput.select();
                    document.execCommand('copy');
                    tempInput.remove();
                }

                statusElement.textContent = 'Voucher code copied.';
            } catch (error) {
                statusElement.textContent = 'Copy failed. Please copy manually.';
            }
        }
    </script>
@endsection