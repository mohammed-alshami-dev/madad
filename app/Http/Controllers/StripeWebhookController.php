<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

/** Receives Stripe's signed events and updates the matching donation. */
class StripeWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $secret = config('services.stripe.webhook_secret');

        if (! $secret) {
            Log::warning('Stripe webhook received but STRIPE_WEBHOOK_SECRET is not set.');

            return response()->json(['error' => 'Webhook not configured'], 503);
        }

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature', ''),
                $secret
            );
        } catch (UnexpectedValueException|SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        $session = $event->data->object;
        $payment = Payment::find($session->metadata->donation_id ?? null);

        if ($event->type === 'checkout.session.completed' && ($session->payment_status ?? null) === 'paid') {
            $payment?->markCompleted($session->payment_intent ?? $session->id);
        }

        if ($event->type === 'checkout.session.expired') {
            $payment?->cancelIfProcessing();
        }

        return response()->json(['status' => 'success']);
    }
}
