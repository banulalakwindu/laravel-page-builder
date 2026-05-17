<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Page catalog (enable / disable)
    |--------------------------------------------------------------------------
    |
    | Each key is a page slug (same as app/Cms/Pages/{key}.php without .php).
    | Use ['enabled' => true] or shorthand true / false.
    |
    | When "catalog" is empty, no HTTP gating is applied (all routes behave as before).
    | When "catalog" is non-empty, only keys listed with enabled true are considered
    | available; use abort_unless_page_builder_page_enabled() in controllers.
    |
    */

    'catalog' => [
        // 'home' => ['enabled' => true],
        // 'contact' => ['enabled' => false],
    ],

    /*
    |--------------------------------------------------------------------------
    | Common sections (shared across pages)
    |--------------------------------------------------------------------------
    |
    | Define shared sections here (e.g. navbar/footer). They are synced to DB
    | under a reserved internal page key and automatically merged into every
    | PageService::getPage($page) payload.
    |
    | Shape: section slug => ['fields' => [...]]
    |
    */

    'common_sections' => [
        // 'common-navbar' => [
        //     'fields' => [
        //         'top_bar_text' => ['type' => 'text', 'default' => '...'],
        //     ],
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Inline definitions (optional fallback)
    |--------------------------------------------------------------------------
    |
    | Same shape as legacy config/pages.php: page key => ['sections' => ...].
    | Used when app/Cms/Pages is missing or empty. Normally leave empty and use CRM files.
    |
    */

    'definitions' => [],

];
