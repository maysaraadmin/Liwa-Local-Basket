<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\DiscountResolver;
use App\Services\OrderCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BasketController extends Controller
{
    public function __construct(
        private OrderCalculator $calculator,
        private DiscountResolver $discountResolver
    ) {}

    public function index(): View
    {
        $basket = session('basket', []);
        $discount = $this->discountResolver->resolve(session('discount_code'), $basket);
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
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::available()
            ->findOrFail($validated['product_id']);

        $variantId = $validated['variant_id'] ?? 0;

        if ($variantId > 0) {
            $variant = ProductVariant::active()->where('product_id', $product->id)->findOrFail($variantId);
            $key = $product->id.'-'.$variant->id;
        } else {
            $key = (string) $product->id;
        }

        $basket = session('basket', []);
        $basket[$key] = min(99, ($basket[$key] ?? 0) + ($validated['quantity'] ?? 1));
        session(['basket' => $basket]);

        return redirect()->route('basket');
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $basket = session('basket', []);

        // Only allow updating keys that already exist in the basket. This
        // prevents injecting arbitrary "{product}-{variant}" keys (which could
        // otherwise pair a product with an unrelated variant at checkout).
        if (! array_key_exists($key, $basket)) {
            return redirect()->route('basket');
        }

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
        $discount = $this->discountResolver->resolve($code, session('basket', []));

        if (! $discount) {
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
}
