<?php

namespace App\Services;

use App\Models\Product;

/**
 * @template T of array{product: Product, quantity: int, line_total: float}
 */
class OrderCalculator
{
    /**
     * @param  array<int, int>  $basket
     * @return array{lines: list<T>, total: float}
     */
    public function calculate(array $basket): array
    {
        $products = Product::active()
            ->whereHas('producer', fn ($query) => $query->where('is_active', true))
            ->whereIn('id', array_keys($basket))
            ->get();

        $lines = [];
        $total = 0.0;

        foreach ($products as $product) {
            $quantity = max(1, (int) ($basket[$product->id] ?? 0));
            $lineTotal = $quantity * (float) $product->price_aed;
            $total += $lineTotal;
            $lines[] = [
                'product' => $product,
                'quantity' => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        return ['lines' => $lines, 'total' => $total];
    }

    /**
     * @param  array<int, int>  $basket
     * @return array{items: list<array{product_id: int, producer_id: int, quantity: int, unit_price_aed: float, line_total_aed: float}>, total: float}
     */
    public function calculateForOrder(array $basket): array
    {
        $products = Product::active()
            ->whereHas('producer', fn ($query) => $query->where('is_active', true))
            ->whereIn('id', array_keys($basket))
            ->get();

        $items = [];
        $total = 0.0;

        foreach ($products as $product) {
            $quantity = max(1, (int) ($basket[$product->id] ?? 0));
            $lineTotal = $quantity * (float) $product->price_aed;
            $total += $lineTotal;
            $items[] = [
                'product_id' => $product->id,
                'producer_id' => $product->producer_id,
                'quantity' => $quantity,
                'unit_price_aed' => (float) $product->price_aed,
                'line_total_aed' => $lineTotal,
            ];
        }

        return ['items' => $items, 'total' => $total];
    }
}
