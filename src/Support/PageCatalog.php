<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Support;

final class PageCatalog
{
    /**
     * @return array<string, array<string, mixed>|bool>
     */
    public static function allEntries(): array
    {
        $pages = (array) config('pages', []);

        if (array_key_exists('catalog', $pages) && is_array($pages['catalog'])) {
            return $pages['catalog'];
        }

        return [];
    }

    public static function enabled(string $pageKey): bool
    {
        $catalog = self::allEntries();

        if ($catalog === []) {
            return true;
        }

        if (! array_key_exists($pageKey, $catalog)) {
            return false;
        }

        $entry = $catalog[$pageKey];

        if (is_bool($entry)) {
            return $entry;
        }

        if (! is_array($entry)) {
            return false;
        }

        return (bool) ($entry['enabled'] ?? false);
    }

    public static function abortUnlessEnabled(string $pageKey, int $status = 404): void
    {
        if (self::enabled($pageKey)) {
            return;
        }

        abort($status);
    }
}
