<?php

namespace App\Services\Payments;

use App\Models\Payment;

interface PaymentGateway
{
    /** True when the keys needed to take payments are set. */
    public function configured(): bool;

    /**
     * Start a checkout for the payment, store the gateway reference on it,
     * and return the URL the donor should be sent to.
     *
     * @throws PaymentException
     */
    public function checkoutUrl(Payment $payment): string;
}
