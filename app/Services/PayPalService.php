<?php

namespace App\Services;

use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalService
{
    protected PayPalClient $provider;

    public function __construct()
    {
        $this->provider = new PayPalClient();
        $this->provider->setApiCredentials(config('paypal'));
        $this->provider->getAccessToken();
    }

    public function createOrder(float $amount, int $orderId): ?string
    {
        $response = $this->provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "reference_id" => "ORDER-{$orderId}",
                    "amount" => [
                        "currency_code" => "PHP",
                        "value" => number_format($amount, 2, '.', '')
                    ]
                ]
            ],
            "application_context" => [
                "cancel_url" => route('paypal.cancel'),
                "return_url" => route('paypal.success', ['order_id' => $orderId]),
            ]
        ]);

        foreach ($response['links'] ?? [] as $link) {
            if ($link['rel'] === 'approve') {
                return $link['href'];
            }
        }

        return null;
    }

    public function captureOrder(string $token): array
    {
        return $this->provider->capturePaymentOrder($token);
    }
}
