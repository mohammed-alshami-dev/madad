<?php

use App\Models\Campaign;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(\Database\Seeders\ContentSeeder::class);
    config(['services.paypal.client_id' => 'id', 'services.paypal.secret' => 'secret', 'services.paypal.mode' => 'sandbox']);
});

function donateWithPayPal($test)
{
    return $test->post('/en/donate', ['campaign_id' => Campaign::first()->id, 'payment_gateway' => 'paypal', 'fixed_amount' => 25]);
}

test('donation form offers card and PayPal', function () {
    $this->get('/en/donate/'.Campaign::first()->id)->assertSee('value="paypal"', false)->assertSee('value="stripe"', false);
});

test('PayPal checkout creates a sandbox order and sends the donor to approve it', function () {
    Http::fake([
        'api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response(['access_token' => 'tok']),
        'api-m.sandbox.paypal.com/v2/checkout/orders' => Http::response(['id' => 'ORDER1', 'links' => [['rel' => 'payer-action', 'href' => 'https://sandbox.paypal.com/approve?token=ORDER1']]]),
    ]);

    donateWithPayPal($this)->assertRedirect('https://sandbox.paypal.com/approve?token=ORDER1');

    $payment = Payment::first();
    expect($payment->payment_gateway)->toBe('paypal')->and($payment->status)->toBe('processing')->and($payment->transaction_number)->toBe('ORDER1');
    Http::assertSent(fn ($r) => $r->url() === 'https://api-m.sandbox.paypal.com/v2/checkout/orders' && $r['purchase_units'][0]['amount']['value'] === '25.00');
});

test('without PayPal keys the donation is canceled instead of failing', function () {
    config(['services.paypal.client_id' => null]);

    donateWithPayPal($this)->assertRedirect();

    expect(Payment::first()->status)->toBe('canceled');
});

test('a PayPal API failure cancels the donation', function () {
    Http::fake(['*' => Http::response(['error' => 'x'], 401)]);

    donateWithPayPal($this)->assertRedirect();

    expect(Payment::first()->status)->toBe('canceled');
});

test('returning from PayPal captures the order and completes the donation', function () {
    Http::fake([
        'api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response(['access_token' => 'tok']),
        'api-m.sandbox.paypal.com/v2/checkout/orders/ORDER1/capture' => Http::response(['status' => 'COMPLETED', 'purchase_units' => [['payments' => ['captures' => [['id' => 'CAP9']]]]]]),
    ]);
    $payment = Payment::create(['campaign_id' => Campaign::first()->id, 'amount' => 25, 'payment_gateway' => 'paypal', 'status' => 'processing', 'transaction_number' => 'ORDER1']);

    $this->get('/en/payment/paypal?donation='.$payment->id.'&token=ORDER1')->assertRedirect();

    expect($payment->fresh()->status)->toBe('completed')->and($payment->fresh()->transaction_number)->toBe('CAP9');
});

test('an uncaptured PayPal order stays unpaid', function () {
    Http::fake([
        'api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response(['access_token' => 'tok']),
        'api-m.sandbox.paypal.com/v2/checkout/orders/ORDER1/capture' => Http::response(['status' => 'PAYER_ACTION_REQUIRED']),
    ]);
    $payment = Payment::create(['campaign_id' => Campaign::first()->id, 'amount' => 25, 'payment_gateway' => 'paypal', 'status' => 'processing', 'transaction_number' => 'ORDER1']);

    $this->get('/en/payment/paypal?donation='.$payment->id)->assertRedirect();

    expect($payment->fresh()->status)->toBe('processing');
});

test('PayPal return cannot complete someone else\'s Stripe or finished payment', function () {
    $stripe = Payment::create(['campaign_id' => Campaign::first()->id, 'amount' => 5, 'payment_gateway' => 'stripe', 'status' => 'processing', 'transaction_number' => 'cs']);

    $this->get('/en/payment/paypal?donation='.$stripe->id)->assertNotFound();
});
