<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Stand-in for a card gateway so checkout works without real keys.
 * Any Luhn-valid, unexpired card is approved except the decline test card.
 */
class DemoPayment
{
    public const SUCCESS_CARD = '4242424242424242';
    public const DECLINE_CARD = '4000000000000002';

    /** @return array{ok: bool, reference?: string, last4?: string, error?: string} */
    public function charge(string $number, string $expiry, string $cvc): array
    {
        $number = preg_replace('/\D/', '', $number);

        if (! self::luhn($number)) {
            return ['ok' => false, 'error' => 'invalid_number'];
        }
        if (! preg_match('#^(0[1-9]|1[0-2])\s*/\s*(\d{2})$#', trim($expiry), $m)
            || now()->startOfMonth()->gt(now()->setDate(2000 + (int) $m[2], (int) $m[1], 1)->startOfMonth())) {
            return ['ok' => false, 'error' => 'expired'];
        }
        if (! preg_match('/^\d{3,4}$/', $cvc)) {
            return ['ok' => false, 'error' => 'invalid_cvc'];
        }
        if ($number === self::DECLINE_CARD) {
            return ['ok' => false, 'error' => 'declined'];
        }

        return ['ok' => true, 'reference' => 'DEMO-'.Str::upper(Str::random(10)), 'last4' => substr($number, -4)];
    }

    public static function luhn(string $number): bool
    {
        if (! preg_match('/^\d{12,19}$/', $number)) {
            return false;
        }
        $sum = 0;
        foreach (str_split(strrev($number)) as $i => $digit) {
            $d = (int) $digit * ($i % 2 ? 2 : 1);
            $sum += $d > 9 ? $d - 9 : $d;
        }

        return $sum % 10 === 0;
    }
}
