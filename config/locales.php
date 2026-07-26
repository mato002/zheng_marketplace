<?php

return [

    'default' => env('APP_LOCALE', 'en'),

    'fallback' => env('APP_FALLBACK_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | Key = locale code (used in URLs and session).
    | native = label shown in the language switcher (always in that language).
    |
    */
    'supported' => [
        'en' => [
            'name' => 'English',
            'native' => 'English',
            'dir' => 'ltr',
        ],
        'zh' => [
            'name' => 'Chinese (Simplified)',
            'native' => '中文',
            'dir' => 'ltr',
        ],
        'es' => [
            'name' => 'Spanish',
            'native' => 'Español',
            'dir' => 'ltr',
        ],
    ],

];
