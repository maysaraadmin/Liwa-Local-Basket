<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user('customer');

        $orders = $customer->orders()->with('items.product', 'slot.location')->latest()->get();

        $totalSpent = $orders->where('status', '!=', 'cancelled')->sum(fn ($order) => (float) $order->total_aed);
        $activeOrders = $orders->whereIn('status', ['pending', 'confirmed', 'ready'])->count();

        return view('customer.dashboard', [
            'customer' => $customer,
            'orders' => $orders,
            'stats' => [
                'total' => $orders->count(),
                'active' => $activeOrders,
                'spent' => $totalSpent,
            ],
        ]);
    }
}
