<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymobPaymentService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $iframeId;
    protected $integrationId;
    protected string $hmac;

    public function __construct()
    {
        $this->baseUrl = 'https://accept.paymob.com/api';
        $this->apiKey = env('PAYMOB_API_KEY');
        $this->iframeId = env('PAYMOB_IFRAME_ID');
        $this->integrationId = env('PAYMOB_CARD_INTEGRATION_ID');
        // $this->integrationId = [5087703,5087762];
        $this->hmac = env('PAYMOB_HMAC_SECRET');
    }

    public function getAuthToken(): string
    {
        $response = Http::post("{$this->baseUrl}/auth/tokens", [
            'api_key' => $this->apiKey,
        ]);

        return $response['token'];
    }

    public function createOrder(string $authToken, int $amountCents): int
    {
        $response = Http::post("{$this->baseUrl}/ecommerce/orders", [
            'auth_token' => $authToken,
            'delivery_needed' => false,
            'merchant_order_id' => uniqid('order_'),
            'amount_cents' => $amountCents,
            'items' => []
        ]);

        return $response['id'];
    }

    public function generatePaymentKey(string $authToken, int $orderId, int $amountCents, array $billingData): string
    {
        $response = Http::post("{$this->baseUrl}/acceptance/payment_keys", [
            'auth_token' => $authToken,
            'amount_cents' => $amountCents,
            'expiration' => 3600,
            'order_id' => $orderId,
            'billing_data' => $billingData,
            'currency' => 'EGP',
            'integration_id' => $this->integrationId,
        ]);

        return $response['token'];
    }

    public function getIframeUrl(string $paymentKey): string
    {
        return "https://accept.paymob.com/api/acceptance/iframes/{$this->iframeId}?payment_token={$paymentKey}";
    }

    public function verifyCallback(array $data): bool
    {
        $fields = [
            'amount_cents', 'created_at', 'currency', 'error_occured',
            'has_parent_transaction', 'id', 'integration_id', 'is_3d_secure',
            'is_auth', 'is_capture', 'is_refunded', 'is_standalone_payment',
            'is_voided', 'order', 'owner', 'pending', 'source_data_pan',
            'source_data_sub_type', 'source_data_type', 'success'
        ];

        $concatenated = '';
        foreach ($fields as $field) {
            $concatenated .= $data[$field] ?? '';
        }

        $calculatedHmac = hash_hmac('sha512', $concatenated, $this->hmac);

        return $calculatedHmac === $data['hmac'];
    }
}
