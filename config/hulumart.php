<?php

return [
    'currency' => 'ETB',

    /*
    |--------------------------------------------------------------------------
    | Store Contact & Location Details
    |--------------------------------------------------------------------------
    */
    'contact' => [
        'phones' => [
            env('HULU_CONTACT_PHONE', '+251 951 379815'),
            env('HULU_CONTACT_PHONE_SECONDARY', '+251 911 777499'),
        ],
        'email' => env('HULU_CONTACT_EMAIL'),
        'location_name' => 'Haile Hotels and Resorts',
        'address' => env('HULU_CONTACT_ADDRESS', 'Haile Hotel, Debre Birhan, ground floor'),
        'map_url' => 'https://maps.app.goo.gl/ECSvSoxfKzJ21vG6A?g_st=atm',
        'hours' => env('HULU_CONTACT_HOURS'),
    ],
];
