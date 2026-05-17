<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Register package migrations
    |--------------------------------------------------------------------------
    |
    | When true, migrations load from the package via loadMigrationsFrom() and
    | run with `php artisan migrate`. Set false if you published migration files
    | into database/migrations (tag: page-builder-migrations) so they are not registered twice.
    |
    */

    'register_migrations' => (bool) env('PAGE_BUILDER_REGISTER_MIGRATIONS', true),

    /*
    |--------------------------------------------------------------------------
    | Upload disk & directory
    |--------------------------------------------------------------------------
    |
    | Image fields are stored on this disk under the given directory (e.g. storage/app/public/pages).
    |
    */

    'upload_disk' => env('PAGE_BUILDER_DISK', 'public'),

    'upload_directory' => 'pages',

    /*
    |--------------------------------------------------------------------------
    | File-based page definitions
    |--------------------------------------------------------------------------
    |
    | Each *.php file in this directory must return ['sections' => [...]].
    | Filename (without .php) is the page key. If the directory is missing or
    | empty, definitions fall back to config('pages.definitions', []) (legacy:
    | top-level page keys in config/pages.php).
    |
    */

    'pages_path' => env('PAGE_BUILDER_PAGES_PATH', ''),

    /*
    |--------------------------------------------------------------------------
    | Page registry cache (optional)
    |--------------------------------------------------------------------------
    |
    | When registry_cache_ttl is greater than 0, PageRegistry::all() is cached.
    | php artisan page:sync clears this cache.
    |
    */

    'registry_cache_ttl' => (int) env('PAGE_BUILDER_REGISTRY_CACHE_TTL', 0),

    'registry_cache_key' => env('PAGE_BUILDER_REGISTRY_CACHE_KEY', 'page_builder.registry'),

    /*
    |--------------------------------------------------------------------------
    | Route middleware alias
    |--------------------------------------------------------------------------
    |
    | Registered in the service provider as an alias for
    | Banulakwin\PageBuilder\Http\Middleware\EnsurePageBuilderPageIsEnabled.
    | Usage: ->middleware('page-builder:home') or page-builder:slug:403
    |
    */

    'middleware_alias' => env('PAGE_BUILDER_MIDDLEWARE_ALIAS', 'page-builder'),

];
