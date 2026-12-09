<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentServices
{
    protected string $secretKey;
    protected string $publicKey;
    protected string $baseUrl;
    protected mixed $httpClient;

    public function __construct()
    {
        $this->secretKey = config('paystack.secret_key');
        $this->publicKey = config('paystack.public_key');
        $this->baseUrl = 'https://api.paystack.co';
        $this->httpClient = Http::withToken($this->secretKey)
            ->baseUrl($this->baseUrl)
            ->acceptJson()
            ->contentType('application/json');
    }

    /**
     * Initialize a transaction
     */
    public function initializeTransaction(array $data)
    {
        try {
            $response = $this->httpClient->post('/transaction/initialize', $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Paystack Initialize Error', [
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            return ['status' => false, 'message' => 'Payment initialization failed'];
        } catch (\Exception $e) {
            Log::error('Paystack Exception', ['error' => $e->getMessage()]);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Verify a transaction
     */
    public function verifyTransaction(string $reference)
    {
        try {
            $response = $this->httpClient->get("/transaction/verify/{$reference}");

            if ($response->successful()) {
                return $response->json();
            }

            return ['status' => false, 'message' => 'Transaction verification failed'];
        } catch (\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Create a transfer recipient
     */
    public function createTransferRecipient(array $data)
    {
        return $this->httpClient->post('/transferrecipient', $data)->json();
    }

    /**
     * Initiate a transfer
     */
    public function initiateTransfer(array $data)
    {
        return $this->httpClient->post('/transfer', $data)->json();
    }

    /**
     * Verify bank account
     */
    public function resolveAccountNumber(string $accountNumber, string $bankCode)
    {
        return $this->httpClient->get("/bank/resolve?account_number={$accountNumber}&bank_code={$bankCode}")->json();
    }

    /**
     * List banks
     */
    public function listBanks(string $country = 'nigeria')
    {
        return $this->httpClient->get("/bank?country={$country}")->json();
    }

    /**
     * Get transaction timeline
     */
    public function fetchTransactionTimeline(string $reference)
    {
        return $this->httpClient->get("/transaction/timeline/{$reference}")->json();
    }

    /**
     * List transactions
     */
    public function listTransactions(array $params = [])
    {
        $query = http_build_query($params);
        return $this->httpClient->get("/transaction?{$query}")->json();
    }

    /**
     * Get public key
     */
    public function getPublicKey()
    {
        return $this->publicKey;
    }
}
