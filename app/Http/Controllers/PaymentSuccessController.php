<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;

class PaymentSuccessController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $sessionId = (string) $request->query('session_id', '');

        if ($sessionId === '') {
            return redirect()->route('catalog');
        }

        $order = Order::where('payment_reference', $sessionId)->first();

        if (! $order) {
            return redirect()->route('catalog');
        }

        $this->syncPaymentStatus($sessionId, $order);

        return redirect()->route('orders.show', $order->reference);
    }

    private function syncPaymentStatus(string $sessionId, Order $order): void
    {
        if (blank(config('services.stripe.secret'))) {
            return;
        }

        try {
            $session = (new StripeClient((string) config('services.stripe.secret')))
                ->checkout
                ->sessions
                ->retrieve($sessionId);

            if ($session->payment_status === 'paid') {
                if (isset($session->amount_total)) {
                    $expected = (int) round(((float) $order->total_aed) * 100);

                    if ((int) $session->amount_total !== $expected) {
                        Log::error('Stripe amount mismatch on success page', [
                            'order' => $order->reference,
                            'expected' => $expected,
                            'actual' => $session->amount_total,
                        ]);

                        return;
                    }
                }

                $order->update(['payment_status' => 'paid']);

                if ($order->isPending()) {
                    $order->transitionTo(Order::STATUS_CONFIRMED);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Unable to verify Stripe session on success page', [
                'order' => $order->reference,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
