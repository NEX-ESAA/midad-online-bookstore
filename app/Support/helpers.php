<?php

if (! function_exists('money')) {
    /** Format an amount in the store currency, e.g. "120.00 ر.س" / "SAR 120.00". */
    function money(float|string|null $amount): string
    {
        $value = number_format((float) $amount, 2);

        return app()->getLocale() === 'ar' ? $value.' '.__('SAR') : 'SAR '.$value;
    }
}
