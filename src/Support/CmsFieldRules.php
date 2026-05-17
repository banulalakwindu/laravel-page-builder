<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Support;

/**
 * Helpers for CMS field `rules` (list of Laravel validation string rules) and legacy `required` flag.
 */
final class CmsFieldRules
{
    /**
     * @param  array<string, mixed>  $config
     * @return list<string>
     */
    public static function ruleStrings(array $config): array
    {
        $rules = $config['rules'] ?? [];

        if (! is_array($rules)) {
            return [];
        }

        $out = [];

        foreach ($rules as $rule) {
            if (is_string($rule) && $rule !== '') {
                $out[] = $rule;
            }
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function isRequired(array $config): bool
    {
        if (($config['required'] ?? false) === true) {
            return true;
        }

        foreach (self::ruleStrings($config) as $rule) {
            if ($rule === 'required') {
                return true;
            }
        }

        return false;
    }

    /**
     * Laravel file/image `max` rule value is kilobytes.
     *
     * @param  array<string, mixed>  $config
     */
    public static function maxFileKilobytes(array $config): ?int
    {
        foreach (self::ruleStrings($config) as $rule) {
            if (preg_match('/^max:(\d+)$/', $rule, $m)) {
                return (int) $m[1];
            }
        }

        return null;
    }

    /**
     * Extensions from a `mimes:jpg,jpeg,png` style rule (no leading dots).
     *
     * @param  array<string, mixed>  $config
     * @return list<string>|null
     */
    public static function mimesExtensions(array $config): ?array
    {
        foreach (self::ruleStrings($config) as $rule) {
            if (preg_match('/^mimes:([\w,\s]+)$/i', $rule, $m)) {
                $parts = [];
                foreach (explode(',', $m[1]) as $piece) {
                    $ext = mb_strtolower(mb_trim((string) $piece));
                    if ($ext !== '') {
                        $parts[] = $ext;
                    }
                }

                return array_values($parts);
            }
        }

        return null;
    }

    /**
     * MIME types suitable for Filament `acceptedFileTypes`, derived from `mimes:` rules.
     *
     * @param  array<string, mixed>  $config
     * @return list<string>|null
     */
    public static function acceptedMimeTypes(array $config): ?array
    {
        $exts = self::mimesExtensions($config);
        if ($exts === null || $exts === []) {
            return null;
        }

        $map = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'avif' => 'image/avif',
            'svg' => 'image/svg+xml',
        ];

        $out = [];

        foreach ($exts as $ext) {
            $mime = $map[$ext] ?? null;
            if ($mime !== null && ! in_array($mime, $out, true)) {
                $out[] = $mime;
            }
        }

        return $out === [] ? null : $out;
    }
}
