<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Support;

use InvalidArgumentException;

final class PageRegistry
{
    private const COMMON_PAGE_KEY = '__common';

    /**
     * @return array<string, array{sections: array<string, array{fields: array<string, mixed>}>}>
     */
    private static function commonPageDefinitionFromConfig(): array
    {
        $pages = (array) config('pages', []);
        $commonSections = (array) ($pages['common_sections'] ?? []);

        if ($commonSections === []) {
            return [];
        }

        return [
            self::COMMON_PAGE_KEY => [
                'sections' => $commonSections,
            ],
        ];
    }

    /**
     * File-based definitions when no CRM PHP files exist (or as a supplement).
     * Supports legacy top-level shape: `['home' => ['sections' => ...]]`.
     *
     * @return array<string, array<string, mixed>>
     */
    private static function definitionsFromConfig(): array
    {
        $pages = (array) config('pages', []);

        if ($pages === []) {
            return self::commonPageDefinitionFromConfig();
        }

        if (array_key_exists('catalog', $pages) || array_key_exists('definitions', $pages)) {
            return array_merge(
                (array) ($pages['definitions'] ?? []),
                self::commonPageDefinitionFromConfig(),
            );
        }

        return array_merge($pages, self::commonPageDefinitionFromConfig());
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function loadFromDisk(): array
    {
        $configured = config('page-builder.pages_path');
        $path = (is_string($configured) && $configured !== '')
            ? $configured
            : app_path('Cms/Pages');

        if (! is_dir($path)) {
            return self::definitionsFromConfig();
        }

        $pages = [];

        foreach (glob($path . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
            $key = basename((string) $file, '.php');
            /** @var mixed $data */
            $data = require $file;
            self::validate($key, $data);
            /** @var array<string, mixed> $data */
            $pages[$key] = $data;
        }

        if ($pages === []) {
            return self::definitionsFromConfig();
        }

        return array_merge($pages, self::commonPageDefinitionFromConfig());
    }

    /**
     * @param  array<string, mixed>  $field
     * @return array<string, mixed>
     */
    private static function stripFieldConfigForPublic(array $field): array
    {
        $out = [];

        foreach (['type', 'label', 'meta', 'disk', 'path'] as $key) {
            if (array_key_exists($key, $field)) {
                $out[$key] = $field[$key];
            }
        }

        $type = (string) ($out['type'] ?? '');

        if (in_array($type, ['group', 'repeater'], true) && isset($field['fields']) && is_array($field['fields'])) {
            $nested = [];
            foreach ($field['fields'] as $name => $sub) {
                if (is_array($sub)) {
                    $nested[(string) $name] = self::stripFieldConfigForPublic($sub);
                }
            }
            $out['fields'] = $nested;
        }

        return $out;
    }

    public static function forgetCache(): void
    {
        $ttl = (int) config('page-builder.registry_cache_ttl', 0);
        if ($ttl <= 0) {
            return;
        }

        $key = (string) config('page-builder.registry_cache_key', 'page_builder.registry');
        cache()->forget($key);
    }

    /**
     * @return array<string, array{sections?: array<string, array{fields: array<string, mixed>}>}>
     */
    public static function all(): array
    {
        $ttl = (int) config('page-builder.registry_cache_ttl', 0);
        if ($ttl > 0) {
            $key = (string) config('page-builder.registry_cache_key', 'page_builder.registry');

            /** @var array<string, array<string, mixed>> $cached */
            $cached = cache()->remember($key, $ttl, fn (): array => self::loadFromDisk());

            return $cached;
        }

        return self::loadFromDisk();
    }

    public static function validate(string $pageKey, mixed $data): void
    {
        if (! is_array($data)) {
            throw new InvalidArgumentException("Page [{$pageKey}] must return an array.");
        }

        if (! isset($data['sections']) || ! is_array($data['sections'])) {
            throw new InvalidArgumentException("Page [{$pageKey}] must contain a 'sections' array.");
        }

        foreach ($data['sections'] as $sectionKey => $section) {
            if (! is_array($section)) {
                throw new InvalidArgumentException("Section [{$sectionKey}] in page [{$pageKey}] must be an array.");
            }

            if (! isset($section['fields']) || ! is_array($section['fields'])) {
                throw new InvalidArgumentException("Section [{$sectionKey}] in page [{$pageKey}] must contain 'fields'.");
            }
        }
    }

    /**
     * Raw `sections` array for a page key (from file or config merge), or empty array.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function sectionsForPage(string $page): array
    {
        $all = self::all();
        $pageConfig = $all[$page] ?? null;

        if (! is_array($pageConfig)) {
            return [];
        }

        $sections = $pageConfig['sections'] ?? [];

        return is_array($sections) ? $sections : [];
    }

    /**
     * Same as {@see sectionsForPage()} — alias for readability where "definitions" is clearer.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function fieldDefinitionsForPage(string $page): array
    {
        return self::sectionsForPage($page);
    }

    /**
     * Per-section field configs safe to expose to the browser (no `default`, no `rules`).
     * Keys: section slug → field name → public field metadata (recursive for group/repeater).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function publicFieldMetadataBySection(string $page): array
    {
        $sections = self::sectionsForPage($page);
        $out = [];

        foreach ($sections as $sectionKey => $section) {
            if (! is_array($section)) {
                continue;
            }

            $fields = $section['fields'] ?? [];
            if (! is_array($fields)) {
                continue;
            }

            $stripped = [];
            foreach ($fields as $fieldName => $fieldConfig) {
                if (is_array($fieldConfig)) {
                    $stripped[(string) $fieldName] = self::stripFieldConfigForPublic($fieldConfig);
                }
            }

            $out[(string) $sectionKey] = $stripped;
        }

        return $out;
    }
}
