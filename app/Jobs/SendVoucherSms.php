<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendVoucherSms implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [30, 120];

    public function __construct(
        private readonly string $phone,
        private readonly string $voucherCode,
        private readonly string $planName,
    ) {
        // Only dispatch after the surrounding DB transaction commits.
        $this->afterCommit = true;
    }

    public function handle(): void
    {
        $apiKey = config('services.mnotify.key');

        if (empty($apiKey)) {
            Log::warning('SendVoucherSms: MNOTIFY_SMS_KEY is not set. SMS not sent.', [
                'phone' => $this->phone,
            ]);
            return;
        }

        $message = "Your Signal Ghana voucher code for {$this->planName} is: {$this->voucherCode}. "
            . "Use this code to connect to the internet. Thank you for your purchase!";

        $response = Http::withoutVerifying()
            ->post('https://api.mnotify.com/api/sms/quick?key=' . $apiKey, [
                'recipient'     => [$this->phone],
                'sender'        => 'SIGNALGHANA',
                'message'       => $message,
                'is_schedule'   => 'false',
                'schedule_date' => '',
            ]);

        $body = $response->json();

        if ((string) ($body['code'] ?? null) !== '2000') {
            Log::error('SendVoucherSms: mNotify returned an error.', [
                'phone'    => $this->phone,
                'response' => $body,
            ]);

            // Throw so the queue retries up to $tries times.
            throw new \RuntimeException('mNotify SMS failed: ' . ($body['message'] ?? 'unknown error'));
        }

        Log::info('SendVoucherSms: SMS sent successfully.', ['phone' => $this->phone]);
    }
}
