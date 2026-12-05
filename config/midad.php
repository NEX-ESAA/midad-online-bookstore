<?php

return [
    // New Syrian pound (after the 2026 redenomination); prices have no decimals.
    'currency' => env('MIDAD_CURRENCY', 'SYP'),
    'currency_decimals' => 0,
    'shipping_fee' => 500,
    'free_shipping_from' => 6000,
    'low_stock_threshold' => 5,
    'max_quantity_per_item' => 10,
    // Sales goal for any 30-day window, shown on the admin dashboard.
    'sales_target' => 1000000,
];
