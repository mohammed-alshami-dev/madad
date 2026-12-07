<?php

use App\Models\Campaign;
use App\Models\Payment;
use App\Models\User;
use Database\Seeders\ContentSeeder;

beforeEach(fn () => $this->seed(ContentSeeder::class));

function stripeSignature(string $payload, string $secret): string
{
    $time = time();

    return "t={$time},v1=" . hash_hmac('sha256', "{$time}.{$payload}", $secret);
}

function checkoutEvent(string $type, Payment $payment, string $status = 'paid'): string
{
    return json_encode([
        'id' => 'evt_test',
        'object' => 'event',
        'type' => $type,
        'data' => ['object' => [
            'id' => 'cs_test_123',
            'object' => 'checkout.session',
            'payment_status' => $status,
            'payment_intent' => 'pi_test_123',
            'metadata' => ['donation_id' => (string) $payment->id],
        ]],
    ]);
}

test('a donation needs an amount and an active campaign', function () {
    $campaign = Campaign::first();

    $this->post('/en/donate', ['campaign_id' => $campaign->id, 'payment_gateway' => 'stripe'])
        ->assertSessionHasErrors('custom_amount');

    $this->post('/en/donate', ['campaign_id' => $campaign->id, 'payment_gateway' => 'stripe', 'fixed_amount' => -5])
        ->assertSessionHasErrors('fixed_amount');

    $campaign->update(['status' => 'inactive']);
    $this->post('/en/donate', ['campaign_id' => $campaign->id, 'payment_gateway' => 'stripe', 'fixed_amount' => 25])
        ->assertSessionHasErrors('campaign_id');

    expect(Payment::count())->toBe(0);
});

test('without a Stripe key the donation is canceled instead of failing', function () {
    config(['services.stripe.secret' => null]);

    $this->post('/en/donate', ['campaign_id' => Campaign::first()->id, 'payment_gateway' => 'stripe', 'fixed_amount' => 25])
        ->assertRedirect();

    expect(Payment::first()->status)->toBe('canceled');
});

test('anonymous donations are not linked to the donor', function () {
    config(['services.stripe.secret' => null]);
    $user = User::factory()->create();

    $this->actingAs($user)->post('/en/donate', ['campaign_id' => Campaign::first()->id, 'payment_gateway' => 'stripe', 'custom_amount' => 40, 'anonymous' => 1]);

    expect(Payment::first())->user_id->toBeNull()->amount->toEqual(40);
});

test('the webhook rejects requests without a valid signature', function () {
    $payment = Payment::create(['campaign_id' => Campaign::first()->id, 'amount' => 25, 'payment_gateway' => 'stripe', 'status' => 'processing', 'transaction_number' => 'cs_test_123']);
    $payload = checkoutEvent('checkout.session.completed', $payment);

    config(['services.stripe.webhook_secret' => null]);
    $this->call('POST', '/stripe/webhook', [], [], [], ['CONTENT_TYPE' => 'application/json'], $payload)->assertStatus(503);

    config(['services.stripe.webhook_secret' => 'whsec_test']);
    $this->call('POST', '/stripe/webhook', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_STRIPE_SIGNATURE' => stripeSignature($payload, 'whsec_wrong')], $payload)
        ->assertStatus(400);

    expect($payment->fresh()->status)->toBe('processing');
});

test('a signed completed checkout marks the donation completed and counts toward the campaign', function () {
    config(['services.stripe.webhook_secret' => 'whsec_test']);
    $campaign = Campaign::first();
    $payment = Payment::create(['campaign_id' => $campaign->id, 'amount' => 25, 'payment_gateway' => 'stripe', 'status' => 'processing', 'transaction_number' => 'cs_test_123']);
    $payload = checkoutEvent('checkout.session.completed', $payment);

    $this->call('POST', '/stripe/webhook', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_STRIPE_SIGNATURE' => stripeSignature($payload, 'whsec_test')], $payload)
        ->assertOk();

    expect($payment->fresh())->status->toBe('completed')->transaction_number->toBe('pi_test_123');
    expect($campaign->fresh()->raised)->toEqual(25.0);
});

test('an expired checkout and the cancel page cancel the donation', function () {
    config(['services.stripe.webhook_secret' => 'whsec_test']);
    $campaignId = Campaign::first()->id;
    $expired = Payment::create(['campaign_id' => $campaignId, 'amount' => 10, 'payment_gateway' => 'stripe', 'status' => 'processing', 'transaction_number' => 'a']);
    $payload = checkoutEvent('checkout.session.expired', $expired, 'unpaid');

    $this->call('POST', '/stripe/webhook', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_STRIPE_SIGNATURE' => stripeSignature($payload, 'whsec_test')], $payload)
        ->assertOk();
    expect($expired->fresh()->status)->toBe('canceled');

    $left = Payment::create(['campaign_id' => $campaignId, 'amount' => 10, 'payment_gateway' => 'stripe', 'status' => 'processing', 'transaction_number' => 'b']);
    $this->get("/en/payment/cancel?donation={$left->id}")->assertRedirect(route('front.donations'));
    expect($left->fresh()->status)->toBe('canceled');
});
