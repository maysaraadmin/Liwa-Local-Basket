<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class OrderConfirmationController extends Controller
{
    public function show(string $reference): View
    {
        $order = Order::with(['items.product', 'slot.location'])
            ->where('reference', $reference)
            ->firstOrFail();

        return view('orders.confirmation', ['order' => $order]);
    }
}
