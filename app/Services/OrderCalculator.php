<?php

namespace App\Services;

use App\Models\DiscountCode;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;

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
     * Convert an AED float to integer cents, avoiding float drift.
     */
    private static function toCents(float $amount): int
    {
        return (int) round($amount * 100);
    }

    /**
     * @param  array<int|string, int>  $basket
     * @return array{lines: list<array{key: string, product: Product, variant: ?ProductVariant, quantity: int, unit_price_cents: int, unit_price: float, line_total_cents: int, line_total: float}>, subtotal_cents: int, subtotal: float, discount_cents: int, discount: float, total_cents: int, total: float}
     */
    public function calculate(array $basket, ?DiscountCode $discount = null): array
    {
        [$products, $variants] = $this->loadProducts($basket);

        $lines = [];
        $subtotalCents = 0;

        foreach ($basket as $key => $quantity) {
            $line = $this->resolveLine($key, $quantity, $products, $variants);

            if ($line === null) {
                continue;
            }

            $lines[] = $line;
            $subtotalCents += $line['line_total_cents'];
        }

        [$discountCents, $discount] = $this->applyDiscount($discount, $subtotalCents);

        $totalCents = $subtotalCents - $discountCents;

        return [
            'lines' => $lines,
            'subtotal_cents' => $subtotalCents,
            'subtotal' => $subtotalCents / 100,
            'discount_cents' => $discountCents,
            'discount' => $discountCents / 100,
            'total_cents' => $totalCents,
            'total' => $totalCents / 100,
        ];
    }

    /**
     * @param  array<int|string, int>  $basket
     * @return array{0: Collection<int, Product>, 1: Collection<int, ProductVariant>}
     */
    private function loadProducts(array $basket): array
    {
        $products = Product::available()
            ->whereIn('id', array_map(fn ($key) => self::parseKey($key)[0], array_keys($basket)))
            ->with('variants')
            ->get()
            ->keyBy('id');

        $variantIds = array_map(fn ($key) => self::parseKey($key)[1], array_keys($basket));
        $variants = ProductVariant::active()
            ->whereIn('id', array_filter($variantIds))
            ->get()
            ->keyBy('id');

        return [$products, $variants];
    }

    /**
     * Resolve a single basket entry into a priced line, or null when it should be
     * skipped (unknown product, sold out, or tampered variant key).
     *
     * @param  Collection<int, Product>  $products
     * @param  Collection<int, ProductVariant>  $variants
     * @return array{key: string, product: Product, variant: ?ProductVariant, quantity: int, unit_price_cents: int, unit_price: float, line_total_cents: int, line_total: float}|null
     */
    private function resolveLine(string|int $key, int $quantity, $products, $variants): ?array
    {
        [$productId, $variantId] = self::parseKey($key);
        $product = $products->get($productId);

        if (! $product) {
            return null;
        }

        $variant = $variantId > 0 ? $variants->get($variantId) : null;

        // Guard against tampered basket keys (e.g. "{productA}-{variantOfB}"):
        // a variant must belong to the product referenced by the key.
        if ($variant && $variant->product_id !== $productId) {
            $variant = null;
        }

        if ($product->isSoldOut() || ($variant && $variant->isSoldOut())) {
            return null;
        }

        $quantity = max(1, (int) $quantity);
        $unitPriceCents = $variant
            ? self::toCents((float) $variant->price_aed)
            : self::toCents((float) $product->price_aed);

        $lineTotalCents = $quantity * $unitPriceCents;

        return [
            'key' => (string) $key,
            'product' => $product,
            'variant' => $variant,
            'quantity' => $quantity,
            'unit_price_cents' => $unitPriceCents,
            'unit_price' => $unitPriceCents / 100,
            'line_total_cents' => $lineTotalCents,
            'line_total' => $lineTotalCents / 100,
        ];
    }

    /**
     * @return array{0: int, 1: ?DiscountCode}
     */
    private function applyDiscount(?DiscountCode $discount, int $subtotalCents): array
    {
        if (! $discount || ! $discount->isUsable($subtotalCents / 100)) {
            return [0, null];
        }

        return [$discount->discountForCents($subtotalCents), $discount];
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
