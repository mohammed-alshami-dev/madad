<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;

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
            'payment_gateway' => 'required|in:stripe',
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
            'transaction_number' => 'TEMP-' . Str::upper(Str::random(10)),
        ]);

        return $this->payWithStripe($payment);
    }

    private function payWithStripe(Payment $payment)
    {
        if (! config('services.stripe.secret')) {
            $payment->update(['status' => 'canceled']);
            flash()->error(__('front.payment_not_configured'));

            return back();
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => config('services.stripe.currency', 'usd'),
                        'product_data' => [
                            'name' => config('app.name') . ' - ' . ($payment->campaign->title['en'] ?? 'Campaign #' . $payment->campaign_id),
                        ],
                        'unit_amount' => (int) round($payment->amount * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'customer_email' => Auth::user()?->email,
                'metadata' => [
                    'donation_id' => $payment->id,
                ],
                'success_url' => route('front.donate_success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('front.donate_cancel') . '?donation=' . $payment->id,
            ]);
        } catch (ApiErrorException $e) {
            Log::error('Stripe checkout failed', ['payment' => $payment->id, 'error' => $e->getMessage()]);
            $payment->update(['status' => 'canceled']);
            flash()->error(__('front.payment_failed'));

            return back();
        }

        $payment->update(['transaction_number' => $session->id]);

        return redirect()->away($session->url);
    }

    public function donate_success(Request $request)
    {
        $sessionId = $request->get('session_id');
        abort_unless($sessionId, 404);

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = StripeSession::retrieve($sessionId);
        } catch (ApiErrorException $e) {
            abort(404);
        }

        if ($session->payment_status !== 'paid') {
            flash()->warning(__('front.payment_not_completed'));

            return redirect()->route('front.index');
        }

        Payment::find($session->metadata->donation_id ?? null)?->markCompleted($session->payment_intent ?? $session->id);

        flash()->success(__('front.payment_success'));

        return redirect()->route(Auth::check() ? 'front.account' : 'front.index');
    }

    public function donate_cancel(Request $request)
    {
        Payment::find($request->get('donation'))?->cancelIfProcessing();

        flash()->info(__('front.payment_canceled'));

        return redirect()->route('front.donations');
    }
}
