<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/** PayPal Orders v2 over plain HTTP. `services.paypal.mode` is "sandbox" (test money) or "live". */
class PayPalGateway implements PaymentGateway
{
    public function configured(): bool
    {
        return config('services.paypal.client_id') && config('services.paypal.secret');
    }

    public function checkoutUrl(Payment $payment): string
    {
        $order = $this->api()->post('/v2/checkout/orders', [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'reference_id' => (string) $payment->id,
                'custom_id' => (string) $payment->id,
                'description' => $payment->productName(),
                'amount' => [
                    'currency_code' => strtoupper(config('services.paypal.currency', 'usd')),
                    'value' => number_format($payment->amount, 2, '.', ''),
                ],
            ]],
            'payment_source' => ['paypal' => ['experience_context' => [
                'user_action' => 'PAY_NOW',
                'return_url' => route('front.paypal_return').'?donation='.$payment->id,
                'cancel_url' => route('front.donate_cancel').'?donation='.$payment->id,
            ]]],
        ]);

        $url = collect($order->json('links', []))->first(fn ($l) => in_array($l['rel'] ?? '', ['payer-action', 'approve']))['href'] ?? null;

        if ($order->failed() || ! $url) {
            throw new PaymentException('PayPal order failed: '.$order->body());
        }

        $payment->update(['transaction_number' => $order->json('id')]);

        return $url;
    }

    /** Capture an approved order. Returns the capture id when the money moved, null otherwise. */
    public function capture(string $orderId): ?string
    {
        $response = $this->api()->withBody('{}', 'application/json')->post("/v2/checkout/orders/{$orderId}/capture");

        if ($response->json('status') !== 'COMPLETED') {
            return null;
        }

        return $response->json('purchase_units.0.payments.captures.0.id') ?? $orderId;
    }

    private function api(): PendingRequest
    {
        $base = config('services.paypal.mode') === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';

        $token = Http::asForm()
            ->withBasicAuth(config('services.paypal.client_id'), config('services.paypal.secret'))
            ->post("$base/v1/oauth2/token", ['grant_type' => 'client_credentials']);

        if ($token->failed()) {
            throw new PaymentException('PayPal login failed: '.$token->body());
        }

        return Http::baseUrl($base)->withToken($token->json('access_token'))->acceptJson()->asJson();
    }
}
