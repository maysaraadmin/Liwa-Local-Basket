<?php

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use App\Contracts\PaymentGateway;
use App\Models\PickupSlot;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $basket = session('basket', []);
        $products = Product::active()
            ->whereHas('producer', fn ($query) => $query->where('is_active', true))
            ->whereIn('id', array_keys($basket))
            ->get();

        if ($products->isEmpty()) {
            return redirect()->route('basket')->with('error', __('messages.empty_basket'));
        }

        $lines = [];
        $total = 0;

        foreach ($products as $product) {
            $quantity = (int) ($basket[$product->id] ?? 0);
            $lineTotal = $quantity * (float) $product->price_aed;
            $total += $lineTotal;
            $lines[] = ['product' => $product, 'quantity' => $quantity, 'line_total' => $lineTotal];
        }

        $slots = PickupSlot::with('location')
            ->where('is_closed', false)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->filter(fn (PickupSlot $slot) => $slot->isSelectable());

        $token = (string) Str::uuid();
        session(['checkout_token' => $token]);

        return view('checkout.index', [
            'lines' => $lines,
            'total' => $total,
            'slots' => $slots,
            'token' => $token,
        ]);
    }

    public function store(Request $request, PlaceOrder $placeOrder): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'pickup_slot_id' => ['required', 'integer'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
            'token' => ['required', 'string'],
            'payment_method' => ['nullable', 'in:pickup,card'],
        ]);

        if (! $request->session()->has('checkout_token') || $validated['token'] !== session('checkout_token')) {
            return redirect()->route('basket')->with('error', __('messages.empty_basket'));
        }

        $basket = session('basket', []);

        try {
            $order = $placeOrder->execute([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'pickup_slot_id' => $validated['pickup_slot_id'],
                'notes' => $validated['notes'] ?? null,
                'consent' => $request->boolean('consent'),
                'locale' => app()->getLocale(),
                'source_qr_slug' => $request->input('src') ?: session('source_qr_slug'),
                'payment_method' => $validated['payment_method'] ?? 'pickup',
            ], $basket);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        if ($order->payment_method === 'card') {
            return redirect()->away(app(PaymentGateway::class)->createCheckoutSession($order));
        }

        return redirect()->route('orders.show', $order->reference);
    }
}
