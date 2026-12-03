<?php

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use App\Contracts\PaymentGateway;
use App\Models\DiscountCode;
use App\Models\PickupSlot;
use App\Services\OrderCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private OrderCalculator $calculator
    ) {}

    public function create(): View|RedirectResponse
    {
        $basket = session('basket', []);
        $discount = $this->resolveDiscount(session('discount_code'));
        $calculation = $this->calculator->calculate($basket, $discount);

        if ($calculation['lines'] === []) {
            return redirect()->route('basket')->with('error', __('messages.empty_basket'));
        }

        $slots = PickupSlot::with('location')
            ->where('is_closed', false)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->filter(fn (PickupSlot $slot) => $slot->isSelectable());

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
        $discount = $this->resolveDiscount(session('discount_code'));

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
                'discount_code' => $discount?->code,
            ], $basket);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        if ($order->payment_method === 'card') {
            return redirect()->away(app(PaymentGateway::class)->createCheckoutSession($order));
        }

        return redirect()->route('orders.show', $order->reference);
    }

    private function resolveDiscount(?string $code): ?DiscountCode
    {
        if (! $code) {
            return null;
        }

        $discount = DiscountCode::where('code', $code)->first();

        $subtotal = (int) $this->calculator->calculate(session('basket', []))['subtotal'];

        return ($discount && $discount->isUsable($subtotal)) ? $discount : null;
    }
}
