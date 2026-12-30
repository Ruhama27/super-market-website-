<?php

return [
    'currency' => 'ETB',

    /*
    |--------------------------------------------------------------------------
    | Store Contact & Location Details
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'phones' => array_values(array_filter([
            env('HULU_CONTACT_PHONE', '+251 951 379815'),
            env('HULU_CONTACT_PHONE_SECONDARY', '+251 911 777499'),
        ], static fn (?string $phone): bool => filled($phone))),
        'email' => env('HULU_CONTACT_EMAIL'),
        'location_name' => env('HULU_LOCATION_NAME', 'Haile Hotels and Resorts'),
        'address' => env('HULU_CONTACT_ADDRESS', 'Haile Hotel, Debre Birhan, ground floor'),
        'map_url' => env('HULU_MAP_URL', 'https://maps.app.goo.gl/ECSvSoxfKzJ21vG6A?g_st=atm'),
        'telegram_url' => env('HULU_TELEGRAM_URL'),
        'hours' => env('HULU_CONTACT_HOURS'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Initial Admin Account (seeded via AdminUserSeeder when env vars are set)
    |--------------------------------------------------------------------------
    */
    'admin' => [
        'name' => env('HULU_ADMIN_NAME', 'Hulu Mart Admin'),
        'email' => env('HULU_ADMIN_EMAIL'),
        'password' => env('HULU_ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTPS Email API (works on Render Free where SMTP port 587 is blocked)
    |--------------------------------------------------------------------------
    */
    'brevo_api_key' => env('BREVO_API_KEY'),
];
