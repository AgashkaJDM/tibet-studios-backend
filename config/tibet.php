<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site languages
    |--------------------------------------------------------------------------
    | tk = Turkmen (default), ru = Russian, en = English.
    | Every translated field in the database ends with _tk, _ru, _en.
    */
    'locales' => ['tk', 'ru', 'en'],

    'default_locale' => 'tk',

    /*
    |--------------------------------------------------------------------------
    | Frontend URL
    |--------------------------------------------------------------------------
    | Demo photos live in the Vue project (frontend/public/images) and are saved
    | in the database as "/images/...". The admin panel needs the frontend address
    | to show them.
    */
    'frontend_url' => env('FRONTEND_URL', 'http://localhost:5173'),

];
