<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    // Mengizinkan semua route API dan sanctum
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout'],

    // Mengizinkan semua metode (GET, POST, PUT, DELETE, OPTIONS)
    'allowed_methods' => ['*'],

    // Mengizinkan akses dari origin manapun. 
    // Jika sudah production, disarankan ganti '*' menjadi ['http://localhost:3000']
    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    // CRITICAL: Harus '*' atau spesifik mencantumkan 'Authorization' dan 'Content-Type'
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Harus TRUE agar header Authorization atau Cookie bisa dikirim/diterima
    'supports_credentials' => true,

];