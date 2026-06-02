<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CORS Configuration — AgroContreras API
    |--------------------------------------------------------------------------
    |
    | Permite que el frontend AngularJS (en otro origen/puerto) se comunique
    | con esta API sin errores de CORS.
    | En producción cambiar 'allowed_origins' al dominio real del frontend.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
