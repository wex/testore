<?php

return [
    'currency' => env('STORE_CURRENCY', 'EUR'),
    'use_net_prices' => env('STORE_NET_PRICES', false),
    'show_net_prices' => env('STORE_SHOW_NET_PRICES', false),
    'price_divider' => env('STORE_PRICE_DIVIDER', 100),
];
