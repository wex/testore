<?php

return [
    'paytrail' => [
        'merchant_id' => env('PAYTRAIL_MERCHANT_ID'),
        'merchant_secret' => env('PAYTRAIL_MERCHANT_SECRET'),
    ],
    'klarna' => [
        'username' => env('KLARNA_USERNAME'),
        'password' => env('KLARNA_PASSWORD'),
    ],
    'svea' => [
        'sellerid' => env('SVEA_SELLERID'),
        'secret' => env('SVEA_SECRET'),
    ],
];
