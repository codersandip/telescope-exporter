<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Export Route Path
    |--------------------------------------------------------------------------
    |
    | The package exposes GET /{path}/{uuid}. It uses Telescope's
    | configured domain and middleware, so access follows the same gate.
    |
    */
    'path' => env('TELESCOPE_EXPORTER_PATH', 'telescope-api'),

    /*
    |--------------------------------------------------------------------------
    | Ignored Headers
    |--------------------------------------------------------------------------
    |
    | A list of headers that should be excluded when generating exports.
    |
    */
    'ignored_headers' => [
        'host',
        'cookie',
        'referer',
        'user-agent',
        'accept-language',
        'accept-encoding',
        'connection',
        'x-xsrf-token',
        'x-csrf-token',
    ],
];
