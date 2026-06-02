<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nombre de la Aplicación
    |--------------------------------------------------------------------------
    | Nombre que se muestra en notificaciones y otros elementos de la interfaz.
    */
    'name' => env('APP_NAME', 'AgroContreras'),

    /*
    |--------------------------------------------------------------------------
    | Entorno de la Aplicación
    |--------------------------------------------------------------------------
    | Define el entorno actual: local, staging o production.
    | Se configura en el archivo .env
    */
    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Modo de Depuración (Debug)
    |--------------------------------------------------------------------------
    | En modo debug se muestran mensajes de error detallados con traza.
    | Desactivarlo en producción para mostrar solo una página de error genérica.
    */
    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL de la Aplicación
    |--------------------------------------------------------------------------
    | URL raíz usada por Artisan para generar URLs correctas.
    | Configurar en .env: APP_URL=http://localhost/agrocontreras
    */
    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Zona Horaria
    |--------------------------------------------------------------------------
    | Zona horaria por defecto de la aplicación.
    | Se usa en funciones de fecha y hora de PHP.
    | América/Lima = Perú (UTC-5)
    */
    'timezone' => 'America/Lima',

    /*
    |--------------------------------------------------------------------------
    | Configuración de Idioma (Locale)
    |--------------------------------------------------------------------------
    | Idioma por defecto para traducciones y métodos de localización de Laravel.
    */
    'locale' => env('APP_LOCALE', 'es'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'es'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'es_PE'),

    /*
    |--------------------------------------------------------------------------
    | Clave de Cifrado
    |--------------------------------------------------------------------------
    | Clave usada por los servicios de cifrado de Laravel.
    | Debe ser una cadena aleatoria de 32 caracteres.
    | Generarla con: php artisan key:generate
    */
    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Modo Mantenimiento
    |--------------------------------------------------------------------------
    | Controlador que determina si la aplicación está en mantenimiento.
    | Drivers disponibles: "file", "cache"
    */
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store'  => env('APP_MAINTENANCE_STORE', 'database'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Datos del Emisor — Comprobantes Electrónicos SUNAT
    |--------------------------------------------------------------------------
    | Información de la empresa emisora para generar comprobantes electrónicos
    | en formato SUNAT (Perú).
    |
    | IMPORTANTE: Completar con los datos reales antes de emitir en producción.
    | Se recomienda poner los valores en el archivo .env y leerlos con env().
    |
    | Ejemplo en .env:
    |   EMISOR_RUC=20123456789
    |   EMISOR_NOMBRE=AGROCONTRERAS S.A.C.
    */
    'emisor_ruc'       => env('EMISOR_RUC',       '20xxxxxxxxx'),
    'emisor_nombre'    => env('EMISOR_NOMBRE',     'AGROCONTRERAS S.A.C.'),
    'emisor_ubigeo'    => env('EMISOR_UBIGEO',     '140101'),
    'emisor_direccion' => env('EMISOR_DIRECCION',  'Tu dirección completa'),
    'emisor_dpto'      => env('EMISOR_DPTO',       'LAMBAYEQUE'),
    'emisor_prov'      => env('EMISOR_PROV',       'CHICLAYO'),
    'emisor_dist'      => env('EMISOR_DIST',       'CHICLAYO'),
    'emisor_telefono'  => env('EMISOR_TELEFONO',   '074-000000'),

];
