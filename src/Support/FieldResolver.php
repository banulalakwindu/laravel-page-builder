<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Support;

use Banulakwin\PageBuilder\Models\PageContent;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use JsonException;

final class FieldResolver
{
    /**
     * @param  array<string, mixed>  $config
     * @return list<array<string, mixed>>
     */
    private function processRepeater(Request $request, array $config, string $path): array
    {
        $items = data_get($request->all(), $path);

        if (! is_array($items)) {
            return [];
        }

        $subFields = (array) ($config['fields'] ?? []);
        $result = [];

        foreach (array_values($items) as $index => $_item) {
            $row = [];
            foreach ($subFields as $subKey => $subConfig) {
                $subPath = "{$path}.{$index}.{$subKey}";
                $row[$subKey] = $this->processField($request, (array) $subConfig, $subPath);
            }
            $result[] = $row;
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array<string, mixed>
     */
    private function processGroup(Request $request, array $config, string $path): array
    {
        $subFields = (array) ($config['fields'] ?? []);
        $result = [];

        foreach ($subFields as $subKey => $subConfig) {
            $subPath = "{$path}.{$subKey}";
            $result[$subKey] = $this->processField($request, (array) $subConfig, $subPath);
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $config
     */
    private function processImage(Request $request, array $config, string $path): mixed
    {
        if ($request->hasFile($path)) {
            /** @var UploadedFile $file */
            $file = $request->file($path);
            $disk = isset($config['disk']) && is_string($config['disk']) && $config['disk'] !== ''
                ? $config['disk']
                : (string) config('page-builder.upload_disk', 'public');
            $directory = isset($config['path']) && is_string($config['path']) && $config['path'] !== ''
                ? $config['path']
                : (string) config('page-builder.upload_directory', 'pages');

            return $file->store($directory, $disk);
        }

        return data_get($request->all(), $path);
    }

    /**
     * @throws JsonException
     */
    private function encodeForStorage(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_array($value)) {
            return json_encode($value, JSON_THROW_ON_ERROR);
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        return json_encode($value, JSON_THROW_ON_ERROR);
    }

    /**
     * @param  array<string, array<string, mixed>>  $fields
     *
     * @throws JsonException
     */
    public function handleSave(Request $request, string $page, string $section, array $fields): void
    {
        foreach ($fields as $key => $config) {
            $path = "{$section}.{$key}";
            $value = $this->processField($request, (array) $config, $path);
            $stored = $this->encodeForStorage($value);

            $model = PageContent::query()->withTrashed()->updateOrCreate(
                [
                    'page' => $page,
                    'section' => $section,
                    'key' => $key,
                ],
                [
                    'value' => $stored,
                ],
            );

            if ($model->trashed()) {
                $model->restore();
            }
        }
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public function processField(Request $request, array $config, string $path): mixed
    {
        $type = $config['type'] ?? 'text';

        return match ($type) {
            'repeater' => $this->processRepeater($request, $config, $path),
            'group' => $this->processGroup($request, $config, $path),
            'image' => $this->processImage($request, $config, $path),
            default => data_get($request->all(), $path),
        };
    }
}
