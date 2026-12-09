<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVoucherOrderRequest;
use App\Http\Resources\InternetPlanResource;
use App\Jobs\SendVoucherSms;
use App\Mail\VoucherPaymentPaidMail;
use App\Models\InternetPlan;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherOrder;
use App\Services\PaymentServices;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class VoucherOrderController extends Controller
{
    protected PaymentServices $payStackService;

    public function __construct(PaymentServices $payStackService)
    {
        $this->payStackService = $payStackService;
    }

    public function create(?InternetPlan $internetPlan = null)
    {
        $internetPlan ??= InternetPlan::query()->orderBy('sort_order', 'asc')->firstOrFail();
        $internetPlan->loadCount('activeVouchers');

        return view('pages.buy-voucher', [
            'theme' => [
                'name' => 'coral',
                'background' => 'linear-gradient(160deg, #3f1d2f 0%, #be123c 50%, #fb7185 100%)',
                'surface' => '#4c1d95',
                'card' => 'rgba(255,255,255,0.09)',
                'text' => '#fff1f2',
                'muted' => '#ffe4e6',
                'accent' => '#fcd34d',
            ],
            'plan' => InternetPlanResource::make($internetPlan)->resolve(),
            'plans' => InternetPlanResource::collection(
                InternetPlan::query()->orderBy('sort_order', 'asc')->get()
            )->resolve(),
        ]);
    }

    // private function store($request)
    // {
    //     $plan = InternetPlan::query()->findOrFail($request->integer('internet_plan_id'));

       

    //     return view('pages.voucher-success', [
    //         'theme' => [
    //             'name' => 'success',
    //             'background' => 'linear-gradient(160deg, #052e16 0%, #047857 50%, #22c55e 100%)',
    //             'surface' => '#064e3b',
    //             'card' => 'rgba(255,255,255,0.08)',
    //             'text' => '#ecfdf5',
    //             'muted' => '#d1fae5',
    //             'accent' => '#fde68a',
    //         ],
    //         'order' => VoucherOrderResource::make($order->load('internetPlan'))->resolve(),
    //     ]);
    // }

    public function makePayment(StoreVoucherOrderRequest $request)
    {
        $plan = InternetPlan::query()->findOrFail($request->integer('internet_plan_id'));
        $email = $request->email ?? 'info@signalghanahotspots.com';
        $voucher = Voucher::query()
            ->where('package_id', $plan->getKey())
            ->where('status', 'active')
            ->first();

        if (! $voucher) {
            return redirect()
                ->route('voucher-orders.create', ['internetPlan' => $plan->slug])
                ->withInput()
                ->with('error', 'This package is currently unavailable. Please choose another package.');
        }
       
        $order = VoucherOrder::create([
            'internet_plan_id' => $plan->getKey(),
            'reference' => 'SG-'.Str::upper(Str::random(8)),
            'full_name' => $request->string('full_name'),
            'email' => $email,
            'phone' => $request->string('phone'),
            'payment_method' => $request->string('payment_method')->toString(),
            'total' => $plan->price,
            'voucher_code' => 'VC-'.Str::upper(Str::random(10)),
            'status' => 'pending',
            'notes' => $request->string('notes')->toString() ?: null,
        ]);
        
        $paymentData = [
            'amount' => $plan->price * 100, // Convert to smallest currency unit
            'email' => $order->email,
            'reference' => $order->reference,
            'callback_url' => route('payment.callback'),
            'metadata' => [
                'order_id' => $order->getKey(),
                'plan_id' => $plan->getKey(),
                'custome_field' => [
                    [
                        'full_name' => $order->full_name,
                        'phone' => $order->phone,
                    ]
                ],                 
            ],
        ];

        $response = $this->payStackService->initializeTransaction($paymentData);
       
        if ($response['status'] && isset($response['data']['authorization_url'])) {
            return redirect()->away($response['data']['authorization_url']);
        }

        return redirect()
            ->route('voucher-orders.create', ['internetPlan' => $plan->slug])
            ->withInput()
            ->with('error', $response['message'] ?? 'Unable to initialize payment. Please try again.');
    }

    public function callback(Request $request)
    {
        $reference = $request->query('reference') ?? $request->query('trxref');

        if (!$reference) {
            return redirect()->route('payment.failed')
                ->with('error', 'Invalid payment reference');
        }

        $verification = $this->payStackService->verifyTransaction($reference);
       
        $isSuccessful = (bool) Arr::get($verification, 'status')
            && Arr::get($verification, 'data.status') === 'success';
           

        if ($isSuccessful) {
            return $this->handleSuccessfulPayment((array) Arr::get($verification, 'data', []));
        }

        return $this->handleFailedPayment($reference, $verification);
    }

    protected function handleSuccessfulPayment(array $paymentData): RedirectResponse
    {
        return DB::transaction(function () use ($paymentData): RedirectResponse {
            $reference = Arr::get($paymentData, 'reference');
            $payment = VoucherOrder::query()
                ->where('reference', $reference)
                ->lockForUpdate()
                ->first();

            if (! $payment && Arr::get($paymentData, 'metadata.order_id')) {
                $payment = VoucherOrder::query()
                    ->lockForUpdate()
                    ->find(Arr::get($paymentData, 'metadata.order_id'));
            }

            if (! $payment) {
                return redirect()->route('payment.failed')
                    ->with('error', 'Payment record not found');
            }

            // Paystack may retry callbacks. If this order is already paid, do not consume a new voucher.
            if ($payment->status === 'paid' && ! empty($payment->voucher_code)) {
                return redirect()->route('payment.success', ['reference' => $payment->reference])
                    ->with('success', 'Payment already confirmed.');
            }

            $voucher = Voucher::query()
                ->where('package_id', $payment->internet_plan_id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (! $voucher) {
                $payment->update([
                    'status' => 'failed',
                    'notes' => 'Payment verified, but no active voucher was available at fulfillment time.',
                ]);

                return redirect()->route('payment.failed')
                    ->with('error', 'Payment was received, but no voucher is currently available. Please contact support.');
            }

            $voucher->update([
                'recipient_phone' => $payment->phone,
                'purchased_date' => now(),
                'customer_phone' => $payment->phone,
                'reference_number' => $payment->reference,
                'payment_method' => $payment->payment_method,
                'payment_reference' => $reference,
                'resent_count' => 0,
                'status' => 'used',
            ]);

            $payment->update([
                'payment_method' => Arr::get($paymentData, 'gateway_response', $payment->payment_method),
                'voucher_code' => $voucher->voucher_code,
                'status' => 'paid',
            ]);

            SendVoucherSms::dispatch(
                $payment->phone,
                $voucher->voucher_code,
                $payment->internetPlan->name,
            );

            $adminEmails = User::query()->where('is_admin', true)->pluck('email')->filter()->all();

            if (! empty($adminEmails)) {
                Mail::to($adminEmails)->queue(new VoucherPaymentPaidMail($payment));
            }

            return redirect()->route('payment.success', ['reference' => $payment->reference])
                ->with('success', 'Payment completed successfully!');
        });
    }

    protected function handleFailedPayment($reference, $verification): RedirectResponse
    {
        $payment = VoucherOrder::query()->where('reference', $reference)->first();

        if ($payment) {
            $payment->update([
                'status' => 'failed',
                'payment_method' => $verification['message'] ?? 'Payment failed',
            ]);
        }

        return redirect()->route('payment.failed')
            ->with('error', $verification['message'] ?? 'Payment failed. Please try again.');
    }

    

     public function success(Request $request)
    {
        $reference = $request->query('reference');
        $payment = null;

        if ($reference) {
            $payment = VoucherOrder::query()->where('reference', $reference)->first();
        }        

        return view('payment.success', compact('payment'));
    }

    /**
     * Failed page
     */
    public function failed()
    {
        return view('payment.failed');
    }

}
