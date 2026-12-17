<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'whatsapp' => [
        'provider' => env('WHATSAPP_PROVIDER', 'wablas'),
    ],

    'maintenance_notification' => [
        'recipient' => env('MAINTENANCE_NOTIFICATION_EMAIL', 'Ridodwikurniawan@gmail.com'),
    ],

    'wablas' => [
        'default_device' => env('WABLAS_DEFAULT_DEVICE', 'pak_alfian'),
        'token' => env('WABLAS_TOKEN'),
        'secret_key' => env('WABLAS_SECRET_KEY'),
        'base_url' => env('WABLAS_BASE_URL', 'https://wablas.com'),
        'server' => env('WABLAS_SERVER'),
        'timeout' => max(5, (int) env('WABLAS_TIMEOUT', 30)),
        'connect_timeout' => max(3, (int) env('WABLAS_CONNECT_TIMEOUT', 10)),
        'fallback_base_urls' => env(
            'WABLAS_FALLBACK_BASE_URLS',
            implode(',', [
                'https://tegal.wablas.com',
                'https://solo.wablas.com',
                'https://jogja.wablas.com',
                'https://kudus.wablas.com',
                'https://pati.wablas.com',
                'https://sby.wablas.com',
                'https://bdg.wablas.com',
                'https://deu.wablas.com',
                'https://texas.wablas.com',
            ])
        ),
        'devices' => [
            'pak_alfian' => [
                'name' => 'Perangkat Pak Alfian',
                'token' => env('WABLAS_ALFIAN_TOKEN', env('WABLAS_PAK_ALFIAN_TOKEN')),
                'secret_key' => env('WABLAS_ALFIAN_SECRET_KEY', env('WABLAS_PAK_ALFIAN_SECRET_KEY')),
                'server' => env('WABLAS_ALFIAN_SERVER', env('WABLAS_SERVER', 'jkt')),
                'base_url' => env('WABLAS_ALFIAN_BASE_URL', env('WABLAS_BASE_URL', 'https://jkt.wablas.com')),
            ],
            'kak_reni' => [
                'name' => 'Perangkat Kak Reni',
                'token' => env('WABLAS_RENI_TOKEN', env('WABLAS_KAK_RENI_TOKEN')),
                'secret_key' => env('WABLAS_RENI_SECRET_KEY', env('WABLAS_KAK_RENI_SECRET_KEY')),
                'server' => env('WABLAS_RENI_SERVER', env('WABLAS_SERVER', 'jkt')),
                'base_url' => env('WABLAS_RENI_BASE_URL', env('WABLAS_BASE_URL', 'https://jkt.wablas.com')),
            ],
            'yayasan' => [
                'name' => 'Perangkat Yayasan',
                'token' => env('WABLAS_YAYASAN_TOKEN'),
                'secret_key' => env('WABLAS_YAYASAN_SECRET_KEY'),
                'server' => env('WABLAS_YAYASAN_SERVER', env('WABLAS_SERVER', 'jkt')),
                'base_url' => env('WABLAS_YAYASAN_BASE_URL', env('WABLAS_BASE_URL', 'https://jkt.wablas.com')),
            ],
        ],
    ],

    'fonnte' => [
        'token' => env('FONNTE_TOKEN'),
        'base_url' => env('FONNTE_BASE_URL', 'https://api.fonnte.com'),
    ],

    'whatsapp_gateway' => [
        'base_url' => env('WHATSAPP_GATEWAY_BASE_URL', 'http://localhost:3000'),
        'api_key' => env('WHATSAPP_GATEWAY_API_KEY'),
        'api_key_header' => env('WHATSAPP_GATEWAY_API_KEY_HEADER', 'X-API-KEY'),
        'timeout' => (int) env('WHATSAPP_GATEWAY_TIMEOUT', 60),
    ],

    'isbn' => [
        'base_url' => env('ISBN_BASE_URL', 'http://127.0.0.1:8000'),
        'admin_url' => env('ISBN_ADMIN_URL', 'http://127.0.0.1:8000/admin/dashboard'),
    ],

];
