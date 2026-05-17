<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Services;

use Banulakwin\PageBuilder\Models\PageContent;
use Banulakwin\PageBuilder\Support\PageCatalog;

final class PageService
{
    private const COMMON_PAGE_KEY = '__common';

    /**
     * @return array<string, array<string, string|null>>
     */
    private function getPageRows(string $page): array
    {
        $rows = PageContent::query()
            ->where('page', $page)
            ->orderBy('section')
            ->orderBy('key')
            ->get(['section', 'key', 'value']);

        /** @var array<string, array<string, string|null>> $grouped */
        $grouped = [];

        foreach ($rows as $row) {
            $section = $row->section;
            if (! isset($grouped[$section])) {
                $grouped[$section] = [];
            }
            $grouped[$section][$row->key] = $row->value;
        }

        return $grouped;
    }

    /**
     * @return array<string, array<string, string|null>>
     */
    public function getPage(string $page): array
    {
        $common = $this->getPageRows(self::COMMON_PAGE_KEY);
        $specific = $this->getPageRows($page);

        return array_replace($common, $specific);
    }

    /**
     * Abort with HTTP status if the page is disabled in `config/pages.php` catalog, then load CMS rows.
     *
     * @return array<string, array<string, string|null>>
     */
    public function getPageWhenEnabled(string $page, int $abortStatus = 404): array
    {
        PageCatalog::abortUnlessEnabled($page, $abortStatus);

        return $this->getPage($page);
    }

    /**
     * @return array<string, string|null>
     */
    public function getSection(string $page, string $section): array
    {
        $rows = PageContent::query()
            ->where('page', $page)
            ->where('section', $section)
            ->orderBy('key')
            ->get(['key', 'value']);

        $pairs = [];
        foreach ($rows as $row) {
            $pairs[$row->key] = $row->value;
        }

        return $pairs;
    }

    /**
     * @return array<string, string|null>
     */
    public function getSectionWhenEnabled(string $page, string $section, int $abortStatus = 404): array
    {
        PageCatalog::abortUnlessEnabled($page, $abortStatus);

        return $this->getSection($page, $section);
    }
}
