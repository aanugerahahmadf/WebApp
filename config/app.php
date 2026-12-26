<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application, which will be used when the
    | framework needs to place the application's name in a notification or
    | other UI elements where an application name needs to be displayed.
    |
    */

    'name' => env('APP_NAME', 'Timeless Florals - Florist Shop'),

    /*
    |--------------------------------------------------------------------------
    | Application Version (API)
    |--------------------------------------------------------------------------
    |
    | Skema versi:
    | - Release      : 1.0.0
    | - Bug fix      : 1.0.1, 1.0.2, 1.0.3, ...
    | - Perubahan besar: 2.0.0, 3.0.0, 4.0.0, ...
    |
    | Versi backend di-upsert otomatis tiap Sabtu oleh
    | scripts/weekly_saturday_update.ps1 (folder root) supaya sinkron dengan
    | versionName aplikasi HP. Bila APP_VERSION tidak ada di .env, fallback
    | di bawah tetap membuat config('app.version') valid.
    |
    */

    'version' => env('APP_VERSION', '1.0.0'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | the application so that it's available within Artisan commands.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Force HTTPS Scheme
    |--------------------------------------------------------------------------
    |
    | Paksa semua URL ter-generate memakai skema https, apa pun skema request
    | yang masuk. Default: false.
    |
    | JANGAN nyalakan hanya karena APP_URL diawali "https://". Panggilan
    | URL::forceScheme() hanya mengganti skema, host-nya tetap mengikuti host
    | request. Akibatnya, kalau developer membuka http://127.0.0.1:8000
    | sementara APP_URL menunjuk domain tunnel (https://xxx.trycloudflare.com),
    | setiap asset berubah menjadi https://127.0.0.1:8000/build/... Browser
    | gagal handshake TLS dan halaman tampil tanpa CSS sama sekali.
    |
    | Di balik tunnel/ reverse proxy, skema https sudah dibaca otomatis oleh
    | Symfony lewat X-Forwarded-Proto karena bootstrap/app.php mendaftarkan
    | trustProxies('*'). Jadi paksaannya tidak diperlukan untuk skripsi ini.
    |
    */

    'force_https_scheme' => env('APP_FORCE_HTTPS_SCHEME', false),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. The timezone
    | is set to "UTC" by default as it is suitable for most use cases.
    |
    */

    'timezone' => env('APP_TIMEZONE', 'UTC'),

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by Laravel's translation / localization methods. This option can be
    | set to any locale for which you plan to have translation strings.
    |
    */

    'locale' => env('APP_LOCALE', 'id'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'id'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is utilized by Laravel's encryption services and should be set
    | to a random, 32 character string to ensure that all encrypted values
    | are secure. You should do this prior to deploying the application.
    |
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
    | Maintenance Mode Driver
    |--------------------------------------------------------------------------
    |
    | These configuration options determine the driver used to determine and
    | manage Laravel's "maintenance mode" status. The "cache" driver will
    | allow maintenance mode to be controlled across multiple machines.
    |
    | Supported drivers: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
