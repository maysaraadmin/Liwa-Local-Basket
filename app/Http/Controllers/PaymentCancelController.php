<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentCancelController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $reference = $request->query('reference');

        if ($reference && Order::where('reference', $reference)->exists()) {
            return redirect()->route('orders.show', $reference)
                ->with('status', __('messages.payment_cancelled'));
        }

        return redirect()->route('checkout');
    }
}
