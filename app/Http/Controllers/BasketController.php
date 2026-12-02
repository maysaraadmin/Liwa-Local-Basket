<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BasketController extends Controller
{
    public function index(): View
    {
        $basket = session('basket', []);
        $products = Product::active()
            ->whereHas('producer', fn ($query) => $query->where('is_active', true))
            ->whereIn('id', array_keys($basket))
            ->get();

        $lines = [];
        $total = 0;

        foreach ($products as $product) {
            $quantity = (int) ($basket[$product->id] ?? 0);
            $lineTotal = $quantity * (float) $product->price_aed;
            $total += $lineTotal;
            $lines[] = ['product' => $product, 'quantity' => $quantity, 'line_total' => $lineTotal];
        }

        return view('basket.index', ['lines' => $lines, 'total' => $total]);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::active()
            ->whereHas('producer', fn ($query) => $query->where('is_active', true))
            ->findOrFail($validated['product_id']);

        $basket = session('basket', []);
        $basket[$product->id] = ($basket[$product->id] ?? 0) + ($validated['quantity'] ?? 1);
        session(['basket' => $basket]);

        return redirect()->route('basket');
    }

    public function update(Request $request, int $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $basket = session('basket', []);
        $quantity = (int) $validated['quantity'];

        if ($quantity < 1) {
            unset($basket[$product]);
        } else {
            $basket[$product] = $quantity;
        }

        session(['basket' => $basket]);

        return redirect()->route('basket');
    }

    public function destroy(int $product): RedirectResponse
    {
        $basket = session('basket', []);
        unset($basket[$product]);
        session(['basket' => $basket]);

        return redirect()->route('basket');
    }
}
