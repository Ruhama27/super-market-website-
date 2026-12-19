<?php

return [
    'currency' => 'ETB',

    /*
    |--------------------------------------------------------------------------
    | Store Contact Details (Editable Placeholders)
    |--------------------------------------------------------------------------
    | Replace these null values or set the corresponding HULU_CONTACT_*
    | environment variables once official Hulu Mart details are confirmed.
    */
    'contact' => [
        'phone' => env('HULU_CONTACT_PHONE'),
        'email' => env('HULU_CONTACT_EMAIL'),
        'address' => env('HULU_CONTACT_ADDRESS'),
        'hours' => env('HULU_CONTACT_HOURS'),
    ],
];
