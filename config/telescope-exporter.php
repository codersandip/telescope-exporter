<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Export Route Path
    |--------------------------------------------------------------------------
    |
    | The package exposes GET /{path}/export/{uuid}. It uses Telescope's
    | configured domain and middleware, so access follows the same gate.
    |
    */
    'path' => env('TELESCOPE_EXPORTER_PATH', 'telescope-api'),
];
