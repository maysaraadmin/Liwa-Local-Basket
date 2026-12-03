<?php

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use App\Contracts\PaymentGateway;
use App\Http\Requests\Customer\PlaceOrderRequest;
use App\Models\PickupSlot;
use App\Services\DiscountResolver;
use App\Services\OrderCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private OrderCalculator $calculator,
        private DiscountResolver $discountResolver
    ) {}

    public function create(): View|RedirectResponse
    {
        $basket = session('basket', []);
        $discount = $this->discountResolver->resolve(session('discount_code'), $basket);
        $calculation = $this->calculator->calculate($basket, $discount);

        if ($calculation['lines'] === []) {
            return redirect()->route('basket')->with('error', __('messages.empty_basket'));
        }

        $slots = PickupSlot::with('location')
            ->where('is_closed', false)
            ->withCount(['orders as active_order_count' => fn ($q) => $q->whereNot('status', 'cancelled')])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->filter(fn (PickupSlot $slot) => $slot->capacity === null || $slot->active_order_count < $slot->capacity);

        $token = (string) Str::uuid();
        session(['checkout_token' => $token]);

        $customer = Auth::guard('customer')->user();

        return view('checkout.index', [
            'lines' => $calculation['lines'],
            'subtotal' => $calculation['subtotal'],
            'discount' => $calculation['discount'],
            'total' => $calculation['total'],
            'discountCode' => $discount?->code,
            'slots' => $slots,
            'token' => $token,
            'customerName' => $customer?->name,
            'customerPhone' => $customer?->phone,
        ]);
    }

    public function store(PlaceOrderRequest $request, PlaceOrder $placeOrder): RedirectResponse
    {
        $validated = $request->validatedData();

        if (! $request->session()->has('checkout_token') || $validated['token'] !== session('checkout_token')) {
            $reference = session('checkout_order_reference');

            if ($reference) {
                return redirect()->route('orders.show', $reference)
                    ->with('status', __('messages.order_already_placed'));
            }

            return redirect()->route('basket')->with('error', __('messages.empty_basket'));
        }

        $basket = session('basket', []);
        $discount = $this->discountResolver->resolve(session('discount_code'), $basket);

        try {
            $order = $placeOrder->execute([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'pickup_slot_id' => $validated['pickup_slot_id'],
                'notes' => $validated['notes'] ?? null,
                'consent' => $validated['consent'] ?? false,
                'locale' => app()->getLocale(),
                'source_qr_slug' => $request->input('src') ?: session('source_qr_slug'),
                'campaign_slug' => session('campaign_slug'),
                'customer_id' => Auth::guard('customer')->id(),
                'payment_method' => $validated['payment_method'] ?? 'pickup',
                'discount_code' => $discount?->code,
            ], $basket);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        session(['checkout_order_reference' => $order->reference]);
        session()->forget(['basket', 'checkout_token', 'discount_code']);

        if ($order->payment_method === 'card') {
            return redirect()->away(app(PaymentGateway::class)->createCheckoutSession($order));
        }

        return redirect()->route('orders.show', $order->reference);
    }
}
