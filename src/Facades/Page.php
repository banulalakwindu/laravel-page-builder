<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Facades;

use Banulakwin\PageBuilder\Services\PageService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static array<string, array<string, string|null>> getPage(string $page)
 * @method static array<string, array<string, string|null>> getPageWhenEnabled(string $page, int $abortStatus = 404)
 * @method static array<string, string|null> getSection(string $page, string $section)
 * @method static array<string, string|null> getSectionWhenEnabled(string $page, string $section, int $abortStatus = 404)
 *
 * @see PageService
 */
final class Page extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PageService::class;
    }
}
