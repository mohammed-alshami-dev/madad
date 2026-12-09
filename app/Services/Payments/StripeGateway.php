<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Stripe\Checkout\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;

class StripeGateway implements PaymentGateway
{
    public function configured(): bool
    {
        return (bool) config('services.stripe.secret');
    }

    public function checkoutUrl(Payment $payment): string
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => config('services.stripe.currency', 'usd'),
                        'product_data' => ['name' => $payment->productName()],
                        'unit_amount' => (int) round($payment->amount * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'customer_email' => Auth::user()?->email,
                'metadata' => ['donation_id' => $payment->id],
                'success_url' => route('front.donate_success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('front.donate_cancel').'?donation='.$payment->id,
            ]);
        } catch (ApiErrorException $e) {
            throw new PaymentException($e->getMessage(), 0, $e);
        }

        $payment->update(['transaction_number' => $session->id]);

        return $session->url;
    }

    /** The paid Checkout Session behind a success redirect, or null if it is not paid. */
    public function paidSession(string $sessionId): ?Session
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::retrieve($sessionId);

        return $session->payment_status === 'paid' ? $session : null;
    }
}
