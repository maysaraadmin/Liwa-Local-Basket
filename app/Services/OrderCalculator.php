<?php

namespace App\Services;

use App\Models\DiscountCode;
use App\Models\Product;
use App\Models\ProductVariant;

/**
 * @template T of array{key: string, product: Product, variant: ?ProductVariant, quantity: int, unit_price: float, line_total: float}
 */
class OrderCalculator
{
    /**
     * Parse a basket key into [productId, variantId].
     * Keys are either "{productId}" (simple) or "{productId}-{variantId}".
     *
     * @return array{0: int, 1: int}
     */
    public static function parseKey(string|int $key): array
    {
        $key = (string) $key;

        if (str_contains($key, '-')) {
            [$productId, $variantId] = explode('-', $key, 2);

            return [(int) $productId, (int) $variantId];
        }

        return [(int) $key, 0];
    }

    /**
     * @param  array<int|string, int>  $basket
     * @return array{lines: list<T>, subtotal: float, discount: float, total: float}
     */
    public function calculate(array $basket, ?DiscountCode $discount = null): array
    {
        $products = Product::active()
            ->whereHas('producer', fn ($query) => $query->where('is_active', true))
            ->whereIn('id', array_map(fn ($key) => self::parseKey($key)[0], array_keys($basket)))
            ->with('variants')
            ->get()
            ->keyBy('id');

        $variantIds = array_map(fn ($key) => self::parseKey($key)[1], array_keys($basket));
        $variants = ProductVariant::active()
            ->whereIn('id', array_filter($variantIds))
            ->get()
            ->keyBy('id');

        $lines = [];
        $subtotal = 0.0;

        foreach ($basket as $key => $quantity) {
            [$productId, $variantId] = self::parseKey($key);
            $product = $products->get($productId);

            if (! $product) {
                continue;
            }

            $variant = $variantId > 0 ? $variants->get($variantId) : null;
            $quantity = max(1, (int) $quantity);
            $unitPrice = $variant ? (float) $variant->price_aed : (float) $product->price_aed;
            $lineTotal = $quantity * $unitPrice;
            $subtotal += $lineTotal;

            $lines[] = [
                'key' => (string) $key,
                'product' => $product,
                'variant' => $variant,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }

        $discountValue = ($discount && $discount->isUsable((int) $subtotal))
            ? $discount->discountFor((int) $subtotal)
            : 0.0;

        return [
            'lines' => $lines,
            'subtotal' => round($subtotal, 2),
            'discount' => $discountValue,
            'total' => round($subtotal - $discountValue, 2),
        ];
    }

    /**
     * @param  array<int|string, int>  $basket
     * @return array{items: list<array{product_id: int, variant_id: ?int, producer_id: int, quantity: int, unit_price_aed: float, line_total_aed: float}>, subtotal: float, discount: float, total: float}
     */
    public function calculateForOrder(array $basket, ?DiscountCode $discount = null): array
    {
        $calculation = $this->calculate($basket, $discount);

        $items = [];

        foreach ($calculation['lines'] as $line) {
            $items[] = [
                'product_id' => $line['product']->id,
                'variant_id' => $line['variant']?->id,
                'producer_id' => $line['product']->producer_id,
                'quantity' => $line['quantity'],
                'unit_price_aed' => $line['unit_price'],
                'line_total_aed' => $line['line_total'],
            ];
        }

        return [
            'items' => $items,
            'subtotal' => $calculation['subtotal'],
            'discount' => $calculation['discount'],
            'total' => $calculation['total'],
        ];
    }
}
