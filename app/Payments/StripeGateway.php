<?php

namespace App\Payments;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class StripeGateway implements PaymentGateway
{
    public function createCheckoutSession(Order $order): string
    {
        Stripe::setApiKey((string) config('services.stripe.secret'));

        $session = Session::create([
            'mode' => 'payment',
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => 'aed',
                    'unit_amount' => (int) round(((float) $order->total_aed) * 100),
                    'product_data' => [
                        'name' => 'Liwa Local Basket order '.$order->reference,
                    ],
                ],
            ]],
            'success_url' => route('payment.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('payment.cancel', ['reference' => $order->reference]),
            'client_reference_id' => $order->reference,
            'metadata' => ['order_id' => (string) $order->id],
        ]);

        $order->update(['payment_reference' => $session->id]);

        return $session->url;
    }
}
