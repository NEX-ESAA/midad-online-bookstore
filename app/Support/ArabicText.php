<?php

namespace App\Support;

class ArabicText
{
    /**
     * Fold Arabic letter variants so "أحمد", "احمد" and "إحمد" match:
     * أ إ آ ٱ → ا, ة → ه, ى → ي, ؤ → و, ئ → ي; strips diacritics and tatweel.
     */
    public static function normalize(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        $text = preg_replace('/[\x{064B}-\x{065F}\x{0670}\x{0640}]/u', '', $text);
        $text = strtr($text, [
            'أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ٱ' => 'ا',
            'ة' => 'ه', 'ى' => 'ي', 'ؤ' => 'و', 'ئ' => 'ي',
        ]);
        $text = mb_strtolower($text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
