<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Console;

use Banulakwin\PageBuilder\Models\PageContent;
use Banulakwin\PageBuilder\Support\PageRegistry;
use Illuminate\Console\Command;
use JsonException;

final class SyncPageContent extends Command
{
    protected $signature = 'page:sync';

    protected $description = 'Insert missing page content rows from config defaults (never overwrites existing values)';

    /**
     * @param  array<string, mixed>  $fieldConfig
     *
     * @throws JsonException
     */
    private function encodedDefault(array $fieldConfig): ?string
    {
        $type = $fieldConfig['type'] ?? 'text';

        return match ($type) {
            'repeater' => json_encode($fieldConfig['default'] ?? [], JSON_THROW_ON_ERROR),
            'group' => json_encode($this->buildDefaultStructure((array) ($fieldConfig['fields'] ?? [])), JSON_THROW_ON_ERROR),
            'image' => $this->nullableStringDefault($fieldConfig['default'] ?? null),
            default => isset($fieldConfig['default']) ? (string) $fieldConfig['default'] : '',
        };
    }

    /**
     * @param  array<string, array<string, mixed>>  $fields
     * @return array<string, mixed>
     */
    private function buildDefaultStructure(array $fields): array
    {
        $result = [];

        foreach ($fields as $key => $cfg) {
            $cfg = (array) $cfg;
            $t = $cfg['type'] ?? 'text';
            $result[$key] = match ($t) {
                'repeater' => $cfg['default'] ?? [],
                'group' => $this->buildDefaultStructure((array) ($cfg['fields'] ?? [])),
                'image' => $cfg['default'] ?? null,
                default => $cfg['default'] ?? '',
            };
        }

        return $result;
    }

    private function nullableStringDefault(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return (string) $value;
    }

    /**
     * @throws JsonException
     */
    public function handle(): int
    {
        PageRegistry::forgetCache();

        $pages = PageRegistry::all();

        foreach ($pages as $pageName => $pageConfig) {
            $sections = (array) ($pageConfig['sections'] ?? []);

            foreach ($sections as $sectionName => $sectionConfig) {
                $fields = (array) ($sectionConfig['fields'] ?? []);

                foreach ($fields as $fieldKey => $fieldConfig) {
                    $row = PageContent::query()->withTrashed()->firstOrCreate(
                        [
                            'page' => (string) $pageName,
                            'section' => (string) $sectionName,
                            'key' => (string) $fieldKey,
                        ],
                        [
                            'value' => $this->encodedDefault((array) $fieldConfig),
                        ],
                    );

                    if ($row->trashed()) {
                        $row->restore();
                    }
                }
            }
        }

        $this->components->info('Page content sync completed.');

        return self::SUCCESS;
    }
}
