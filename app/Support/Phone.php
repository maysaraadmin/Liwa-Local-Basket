<?php

namespace App\Support;

class Phone
{
    /**
     * Normalize a raw phone string to the canonical UAE international format
     * (e.g. "+971501234567"), or return null when it is not a valid value.
     */
    public static function normalize(string $raw): ?string
    {
        $digits = preg_replace('/[^0-9]/', '', $raw);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '00971')) {
            $digits = '971'.substr($digits, 5);
        } elseif (str_starts_with($digits, '971') && strlen($digits) === 12) {
            // already international
        } elseif (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = '971'.substr($digits, 1);
        }

        return preg_match('/^9715[0-9]{8}$/', $digits) === 1 ? '+'.$digits : null;
    }
}
