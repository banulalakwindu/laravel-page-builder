<?php

declare(strict_types=1);

use Banulakwin\PageBuilder\Services\PageService;
use Banulakwin\PageBuilder\Support\PageCatalog;

if (! function_exists('page')) {
    /**
     * @return array<string, array<string, string|null>>
     */
    function page(string $page): array
    {
        return app(PageService::class)->getPage($page);
    }
}

if (! function_exists('page_builder_page_enabled')) {
    function page_builder_page_enabled(string $pageKey): bool
    {
        return PageCatalog::enabled($pageKey);
    }
}

if (! function_exists('abort_unless_page_builder_page_enabled')) {
    function abort_unless_page_builder_page_enabled(string $pageKey, int $status = 404): void
    {
        PageCatalog::abortUnlessEnabled($pageKey, $status);
    }
}

if (! function_exists('page_when_enabled')) {
    /**
     * @return array<string, array<string, string|null>>
     */
    function page_when_enabled(string $page, int $abortStatus = 404): array
    {
        return app(PageService::class)->getPageWhenEnabled($page, $abortStatus);
    }
}

if (! function_exists('page_section_when_enabled')) {
    /**
     * @return array<string, string|null>
     */
    function page_section_when_enabled(string $page, string $section, int $abortStatus = 404): array
    {
        return app(PageService::class)->getSectionWhenEnabled($page, $section, $abortStatus);
    }
}
