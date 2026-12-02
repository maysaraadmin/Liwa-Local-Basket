<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGateway
{
    /**
     * Create a hosted checkout session for the order and return the redirect URL.
     */
    public function createCheckoutSession(Order $order): string;
}
