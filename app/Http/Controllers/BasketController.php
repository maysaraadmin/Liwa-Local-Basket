<?php

namespace App\Http\Controllers;

use App\Models\DiscountCode;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\OrderCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BasketController extends Controller
{
    public function __construct(
        private OrderCalculator $calculator
    ) {}

    public function index(): View
    {
        $basket = session('basket', []);
        $discount = $this->resolveDiscount(session('discount_code'));
        $calculation = $this->calculator->calculate($basket, $discount);

        return view('basket.index', [
            'lines' => $calculation['lines'],
            'subtotal' => $calculation['subtotal'],
            'discount' => $calculation['discount'],
            'total' => $calculation['total'],
            'discountCode' => $discount?->code,
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'variant_id' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::active()
            ->whereHas('producer', fn ($query) => $query->where('is_active', true))
            ->findOrFail($validated['product_id']);

        $variantId = $validated['variant_id'] ?? 0;

        if ($variantId > 0) {
            $variant = ProductVariant::active()->where('product_id', $product->id)->findOrFail($variantId);
            $key = $product->id.'-'.$variant->id;
        } else {
            $key = (string) $product->id;
        }

        $basket = session('basket', []);
        $basket[$key] = ($basket[$key] ?? 0) + ($validated['quantity'] ?? 1);
        session(['basket' => $basket]);

        return redirect()->route('basket');
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $basket = session('basket', []);
        $quantity = (int) $validated['quantity'];

        if ($quantity < 1) {
            unset($basket[$key]);
        } else {
            $basket[$key] = $quantity;
        }

        session(['basket' => $basket]);

        return redirect()->route('basket');
    }

    public function destroy(string $key): RedirectResponse
    {
        $basket = session('basket', []);
        unset($basket[$key]);
        session(['basket' => $basket]);

        return redirect()->route('basket');
    }

    public function applyDiscount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $discount = DiscountCode::where('code', $code)->first();

        $subtotal = (int) $this->calculator->calculate(session('basket', []))['subtotal'];

        if (! $discount || ! $discount->isUsable($subtotal)) {
            session()->forget('discount_code');

            return redirect()->route('basket')->with('error', __('messages.invalid_discount'));
        }

        session(['discount_code' => $discount->code]);

        return redirect()->route('basket')->with('status', __('messages.discount_applied'));
    }

    public function removeDiscount(): RedirectResponse
    {
        session()->forget('discount_code');

        return redirect()->route('basket');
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
