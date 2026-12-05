<?php

if (! function_exists('money')) {
    /** Format an amount in the store currency (Syrian pounds, no decimals), e.g. "1,800 ل.س" / "SYP 1,800". */
    function money(float|string|null $amount): string
    {
        $code = config('midad.currency');
        $value = number_format((float) $amount, config('midad.currency_decimals'));

        return app()->getLocale() === 'ar' ? $value.' '.__($code) : $code.' '.$value;
    }
}
