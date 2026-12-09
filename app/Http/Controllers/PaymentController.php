<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Payment;
use App\Services\Payments\PayPalGateway;
use App\Services\Payments\PaymentException;
use App\Services\Payments\PaymentGateway;
use App\Services\Payments\StripeGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Stripe\Exception\ApiErrorException;

class PaymentController extends Controller
{
    public function donate(Campaign $campaign)
    {
        abort_unless($campaign->status === 'active', 404);

        $campaign->load(['image', 'gallery', 'category', 'donations']);

        $otherCampaigns = Campaign::with(['image', 'category', 'donations'])
            ->where('status', 'active')
            ->whereKeyNot($campaign->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('front.donate', compact('campaign', 'otherCampaigns'));
    }

    public function donate_process(Request $request)
    {
        $data = $request->validate([
            'campaign_id' => ['required', Rule::exists('campaigns', 'id')->where('status', 'active')],
            'fixed_amount' => 'nullable|numeric|min:1|max:100000',
            'custom_amount' => 'nullable|numeric|min:1|max:100000',
            'payment_gateway' => 'required|in:stripe,paypal',
            'anonymous' => 'nullable|boolean',
        ]);

        $amount = $data['custom_amount'] ?? $data['fixed_amount'] ?? null;

        if (! $amount) {
            return back()->withErrors(['custom_amount' => __('front.amount_required')])->withInput();
        }

        $payment = Payment::create([
            'campaign_id' => $data['campaign_id'],
            'user_id' => $request->boolean('anonymous') ? null : Auth::id(),
            'amount' => round((float) $amount, 2),
            'payment_gateway' => $data['payment_gateway'],
            'status' => 'processing',
            'transaction_number' => 'TEMP-'.Str::upper(Str::random(10)),
        ]);

        return $this->checkout($payment, $this->gateway($data['payment_gateway']));
    }

    private function gateway(string $name): PaymentGateway
    {
        return $name === 'paypal' ? app(PayPalGateway::class) : app(StripeGateway::class);
    }

    private function checkout(Payment $payment, PaymentGateway $gateway)
    {
        if (! $gateway->configured()) {
            return $this->fail($payment, 'payment_not_configured');
        }

        try {
            return redirect()->away($gateway->checkoutUrl($payment));
        } catch (PaymentException $e) {
            Log::error('Checkout failed', ['payment' => $payment->id, 'gateway' => $payment->payment_gateway, 'error' => $e->getMessage()]);

            return $this->fail($payment, 'payment_failed');
        }
    }

    private function fail(Payment $payment, string $messageKey)
    {
        $payment->update(['status' => 'canceled']);
        flash()->error(__("front.$messageKey"));

        return back();
    }

    public function donate_success(Request $request, StripeGateway $stripe)
    {
        $sessionId = $request->get('session_id');
        abort_unless($sessionId, 404);

        try {
            $session = $stripe->paidSession($sessionId);
        } catch (ApiErrorException $e) {
            abort(404);
        }

        if (! $session) {
            return $this->notCompleted();
        }

        Payment::find($session->metadata->donation_id ?? null)?->markCompleted($session->payment_intent ?? $session->id);

        return $this->thankYou();
    }

    /** PayPal sends the donor back here after approving; we capture the money now. */
    public function paypal_return(Request $request, PayPalGateway $paypal)
    {
        $payment = Payment::where('payment_gateway', 'paypal')->where('status', 'processing')->find($request->get('donation'));
        abort_unless($payment, 404);

        try {
            $capture = $paypal->capture($payment->transaction_number);
        } catch (PaymentException $e) {
            Log::error('PayPal capture failed', ['payment' => $payment->id, 'error' => $e->getMessage()]);
            $capture = null;
        }

        if (! $capture) {
            return $this->notCompleted();
        }

        $payment->markCompleted($capture);

        return $this->thankYou();
    }

    public function donate_cancel(Request $request)
    {
        Payment::find($request->get('donation'))?->cancelIfProcessing();

        flash()->info(__('front.payment_canceled'));

        return redirect()->route('front.donations');
    }

    private function notCompleted()
    {
        flash()->warning(__('front.payment_not_completed'));

        return redirect()->route('front.index');
    }

    private function thankYou()
    {
        flash()->success(__('front.payment_success'));

        return redirect()->route(Auth::check() ? 'front.account' : 'front.index');
    }
}
