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

    // Allow CORS for REST API and GraphQL routes
    'paths' => ['api/*', 'graphql', 'graphql/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Allow requests from frontend (Docker container and localhost)
    'allowed_origins' => [
        'http://localhost:3000',  // Nuxt dev server (browser access)
        'http://nuxt:3000',       // Docker service name (container-to-container)
        env('FRONTEND_URL', '*'), // Production frontend URL
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
