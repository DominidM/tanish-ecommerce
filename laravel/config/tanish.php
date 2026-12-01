<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuración propia de TANISH
    |--------------------------------------------------------------------------
    */

    'whatsapp_number' => env('TANISH_WHATSAPP_NUMBER', '51975852932'),

    'store_url' => rtrim((string) env('TANISH_STORE_URL', env('WOOCOMMERCE_URL', 'http://localhost:8080')), '/'),

    'currency' => env('TANISH_CURRENCY', 'PEN'),

    'currency_symbol' => env('TANISH_CURRENCY_SYMBOL', 'S/'),

    'contact_email' => env('TANISH_CONTACT_EMAIL', 'contacto@tanish.com'),

    'admin_email' => env('TANISH_ADMIN_EMAIL_TO', 'solvegrades@gmail.com'),

    'contact_phone' => env('TANISH_CONTACT_PHONE', '+51 999 999 999'),

    'contact_hours' => env('TANISH_CONTACT_HOURS', 'Lun - Sáb: 9:00 AM - 6:00 PM'),

    'front' => [
        'products_per_page' => (int) env('TANISH_PRODUCTS_PER_PAGE', 9),
    ],

    'admin' => [
        'username' => env('TANISH_ADMIN_USERNAME', 'tanish_admin'),
        'email' => env('TANISH_ADMIN_EMAIL', 'tanish_admin@tanish.local'),
        'password' => env('TANISH_ADMIN_PASSWORD'),
    ],
];
