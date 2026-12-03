<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $signature = (string) $request->header('Stripe-Signature', '');
        $secret = (string) config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($request->getContent(), $signature, $secret);
        } catch (\Throwable) {
            return new Response('Invalid signature', 400);
        }

        if (in_array($event->type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            $session = $event->data->object;
            $order = Order::where('payment_reference', $session->id)->first();

            if ($order) {
                $this->markPaid($order, $session);
            }
        }

        if ($event->type === 'checkout.session.async_payment_failed') {
            $session = $event->data->object;
            $order = Order::where('payment_reference', $session->id)->first();

            if ($order) {
                $order->update(['payment_status' => 'failed']);
            }
        }

        return new Response('ok');
    }

    private function markPaid(Order $order, object $session): void
    {
        // Verify the amount matches the order to avoid marking an order paid
        // for a tampered/partial session. Skipped when the event omits it.
        if (isset($session->amount_total)) {
            $expected = (int) round(((float) $order->total_aed) * 100);

            if ((int) $session->amount_total !== $expected) {
                Log::error('Stripe amount mismatch', [
                    'order' => $order->reference,
                    'expected' => $expected,
                    'actual' => $session->amount_total,
                ]);

                return;
            }
        }

        $order->update(['payment_status' => 'paid']);

        // Advance the order through the state machine if it is still pending.
        if ($order->isPending()) {
            $order->transitionTo(Order::STATUS_CONFIRMED);
        }
    }
}
