<?php

namespace App\Services;

use App\Models\DiscountCode;

class DiscountResolver
{
    public function __construct(
        private OrderCalculator $calculator
    ) {}

    public function resolve(?string $code, array $basket): ?DiscountCode
    {
        if (! $code) {
            return null;
        }

        $discount = DiscountCode::where('code', $code)->first();

        $subtotal = (float) $this->calculator->calculate($basket)['subtotal'];

        return ($discount && $discount->isUsable($subtotal)) ? $discount : null;
    }
}
