<?php
return [
    'server_key' => env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-WYUB58TmBZJmPQPZX1HB87V3'),
    'client_key' => env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-XWVFStMNP-NY3ywj'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),

    // Tambahan untuk Payout/Iris
    'iris_base_url_sandbox'    => 'https://app.sandbox.midtrans.com/iris/api/v1',
    'iris_base_url_production' => 'https://app.midtrans.com/iris/api/v1',
];