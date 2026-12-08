<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $guarded = [];

    public function donor()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault();
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id')->withDefault();
    }

    /** Product line shown on the gateway's checkout page. */
    public function productName(): string
    {
        return config('app.name').' - '.($this->campaign->title['en'] ?? 'Campaign #'.$this->campaign_id);
    }

    /** Mark as paid. Safe to call twice (Stripe sends both the redirect and the webhook). */
    public function markCompleted(?string $transaction = null): void
    {
        if ($this->status === 'completed') {
            return;
        }

        $this->update([
            'status' => 'completed',
            'transaction_number' => $transaction ?? $this->transaction_number,
        ]);
    }

    /** A payment that never finished (cancelled or expired checkout). */
    public function cancelIfProcessing(): void
    {
        if ($this->status === 'processing') {
            $this->update(['status' => 'canceled']);
        }
    }
}
