<?php

return [

    /*
    |--------------------------------------------------------------------------
    | GraphQL
    |--------------------------------------------------------------------------
    |
    | Here you may enable the GraphQL API, and select which resources
    | are available to be queried, depending on your site's needs.
    |
    | ⚠️ WARNING: GraphQL is NOT available in Statamic free edition.
    | It requires Statamic Pro ($275 for production, free during development).
    | To enable Pro: sail artisan statamic:pro:enable
    |
    | This project uses REST API instead (see config/statamic/api.php)
    |
    | https://statamic.dev/graphql
    |
    */

    'enabled' => env('STATAMIC_GRAPHQL_ENABLED', false),

    'resources' => [
        'collections' => true,  // Enable collections for GraphQL
        'navs' => false,
        'taxonomies' => false,
        'assets' => true,  // Enable assets for images
        'globals' => false,
        'forms' => false,
        'sites' => false,
        'users' => false,  // Keep users private
    ],

    /*
    |--------------------------------------------------------------------------
    | Queries
    |--------------------------------------------------------------------------
    |
    | Here you may list queries to be added to the Statamic schema.
    |
    | https://statamic.dev/graphql#custom-queries
    |
    */

    'queries' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Mutations
    |--------------------------------------------------------------------------
    |
    | Here you may list mutations to be added to the Statamic schema.
    |
    | https://statamic.dev/graphql#custom-mutations
    */

    'mutations' => [
        'voteForApero' => \App\GraphQL\Mutations\VoteForApero::class,
        'createAperoSuggestion' => \App\GraphQL\Mutations\CreateAperoSuggestion::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    |
    | Here you may list middleware to be added to the Statamic schema.
    |
    | https://statamic.dev/graphql#custom-middleware
    |
    */

    'middleware' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Caching
    |--------------------------------------------------------------------------
    |
    | By default, Statamic will cache each request until the specified
    | expiry, or until content is changed. See the documentation for
    | more details on how to customize your cache implementation.
    |
    | https://statamic.dev/graphql#caching
    |
    */

    'cache' => [
        'expiry' => 60,
    ],

];
