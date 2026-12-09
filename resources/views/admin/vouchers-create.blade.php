@extends('admin.layout', ['title' => 'Create Voucher'])

@section('content')
    <section class="space-y-6">
        <div class="max-w-4xl">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-white/60">Voucher admin</p>
            <h1 class="mt-2 text-4xl font-black text-white">Add a voucher</h1>
            <p class="mt-4 max-w-2xl text-lg leading-8 text-white/80">Create a voucher record with the package, payment, recipient, and tracking details in one place.</p>
        </div>

        @if (session('success'))
            <div class="rounded-3xl border border-green-700 bg-green-600 px-5 py-4 text-sm font-medium text-white">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-3xl border border-red-700 bg-red-600 px-5 py-4 text-sm font-medium text-white">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-3xl border border-red-700 bg-red-600 px-5 py-4 text-sm font-medium text-white">               
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-6 xl:grid-cols-3">
            <section class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl xl:col-span-1">
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-white/60">Bulk import</p>
                <h2 class="mt-2 text-2xl font-bold text-white">Upload Excel or CSV</h2>
                <p class="mt-3 text-sm leading-7 text-white/75">Drop in a spreadsheet with the voucher columns and the admin account will be recorded automatically as the uploader.</p>

                <form method="POST" action="{{ route('admin.vouchers.import') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label class="mb-2 block text-sm font-medium text-white/85" for="import_package_id">Package for imported vouchers</label>
                        <select id="import_package_id" name="package_id" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                            <option value="">Select a package</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" @selected((string) old('package_id') === (string) $plan->id)>{{ $plan->name }} - GH₵ {{ $plan->price }}</option>
                            @endforeach
                        </select>
                        @error('package_id') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-white/85" for="file">Spreadsheet file</label>
                        <input id="file" name="file" type="file" accept=".xlsx,.xls,.csv" class="block w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm text-white file:mr-4 file:rounded-full file:border-0 file:bg-white file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-950 focus:border-white/35 focus:outline-none">
                        @error('file') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5">Import vouchers</button>
                </form>

                <div class="mt-5 rounded-3xl border border-white/10 bg-slate-950/20 p-4 text-sm text-white/75">
                    <p class="font-semibold text-white">Download a sample file</p>
                    <p class="mt-2 leading-7">Use the template below to match the import columns before uploading your vouchers.</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ url('samples/vouchers-sample.csv') }}" download class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">Download CSV</a>
                        <a href="{{ url('samples/vouchers-sample.xlsx') }}" download class="rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/15">Download Excel</a>
                    </div>
                    <p class="mt-4 text-xs uppercase tracking-[0.24em] text-white/50">The selected package will be applied to every imported voucher.</p>
                </div>
            </section>

            <form method="POST" action="{{ route('admin.vouchers.store') }}" class="space-y-6 xl:col-span-2">
            @csrf

            <div class="grid gap-6 xl:grid-cols-2">
                <section class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-white/60">Voucher details</p>
                            <h2 class="mt-2 text-2xl font-bold text-white">Code, plan, and pricing</h2>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-white/85" for="voucher_code">Voucher code</label>
                            <input id="voucher_code" name="voucher_code" value="{{ old('voucher_code') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="VC-1234567890">
                            @error('voucher_code') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="package_id">Package</label>
                            <select id="package_id" name="package_id" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                                <option value="">Select a package</option>
                                @foreach ($plans as $plan)
                                    <option value="{{ $plan->id }}" @selected((string) old('package_id') === (string) $plan->id)>{{ $plan->name }} - GH₵ {{ $plan->price }}</option>
                                @endforeach
                            </select>
                            @error('package_id') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="price">Price</label>
                            <input id="price" name="price" type="number" step="0.01" value="{{ old('price') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="0.00">
                            @error('price') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>

                        {{-- <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="status">Status</label>
                            <input id="status" name="status" value="{{ old('status', 'active') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="active">
                            @error('status') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div> --}}

                        {{-- <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="batch_id">Batch ID</label>
                            <input id="batch_id" name="batch_id" value="{{ old('batch_id') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="Batch-001">
                            @error('batch_id') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div> --}}

                        {{-- <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="resent_count">Resent count</label>
                            <input id="resent_count" name="resent_count" type="number" min="0" value="{{ old('resent_count', 0) }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="0">
                            @error('resent_count') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div> --}}

                        {{-- <div class="sm:col-span-2 rounded-3xl border border-white/10 bg-slate-950/20 p-4">
                            <div class="text-sm font-medium text-white/70">Uploaded by</div>
                            <div class="mt-1 text-white">{{ auth()->user()->name ?? 'Current admin' }}</div>
                            <p class="mt-2 text-sm text-white/60">This is saved automatically from the logged-in admin account.</p>
                        </div> --}}
                    </div>
                </section>

                {{-- <section class="rounded-4xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-white/60">Recipient and payment</p>
                    <h2 class="mt-2 text-2xl font-bold text-white">Delivery and payment tracking</h2>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="recipient_phone">Recipient phone</label>
                            <input id="recipient_phone" name="recipient_phone" value="{{ old('recipient_phone') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="0240000000">
                            @error('recipient_phone') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="customer_phone">Customer phone</label>
                            <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="0240000000">
                            @error('customer_phone') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="reference_number">Reference number</label>
                            <input id="reference_number" name="reference_number" value="{{ old('reference_number') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="REF-0001">
                            @error('reference_number') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="payment_method">Payment method</label>
                            <input id="payment_method" name="payment_method" value="{{ old('payment_method') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="mobile money">
                            @error('payment_method') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="payment_reference">Payment reference</label>
                            <input id="payment_reference" name="payment_reference" value="{{ old('payment_reference') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white placeholder:text-white/35 focus:border-white/35 focus:outline-none" placeholder="PAY-0001">
                            @error('payment_reference') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="purchased_date">Purchased date</label>
                            <input id="purchased_date" name="purchased_date" type="date" value="{{ old('purchased_date') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                            @error('purchased_date') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-white/85" for="expiry_date">Expiry date</label>
                            <input id="expiry_date" name="expiry_date" type="date" value="{{ old('expiry_date') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white focus:border-white/35 focus:outline-none">
                            @error('expiry_date') <p class="mt-2 text-sm text-rose-200">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section> --}}
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:-translate-y-0.5">Save voucher</button>
                <a href="{{ route('admin.dashboard') }}" class="rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Back to dashboard</a>
            </div>
            </form>
        </div>
    </section>
@endsection