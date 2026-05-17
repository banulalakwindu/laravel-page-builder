<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Tests\Unit;

use Banulakwin\PageBuilder\Support\PageCatalog;
use Banulakwin\PageBuilder\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpKernel\Exception\HttpException;

class PageCatalogTest extends TestCase
{
    #[Test]
    public function it_treats_all_pages_as_enabled_when_catalog_is_empty(): void
    {
        config()->set('pages', ['catalog' => []]);

        $this->assertTrue(PageCatalog::enabled('home'));
        $this->assertTrue(PageCatalog::enabled('any-slug'));
    }

    #[Test]
    public function it_respects_enabled_array_entries(): void
    {
        config()->set('pages', [
            'catalog' => [
                'home' => ['enabled' => true],
                'contact' => ['enabled' => false],
            ],
        ]);

        $this->assertTrue(PageCatalog::enabled('home'));
        $this->assertFalse(PageCatalog::enabled('contact'));
        $this->assertFalse(PageCatalog::enabled('missing'));
    }

    #[Test]
    public function it_supports_boolean_catalog_shorthand(): void
    {
        config()->set('pages', [
            'catalog' => [
                'home' => true,
                'archived' => false,
            ],
        ]);

        $this->assertTrue(PageCatalog::enabled('home'));
        $this->assertFalse(PageCatalog::enabled('archived'));
    }

    #[Test]
    public function it_aborts_when_page_is_disabled(): void
    {
        config()->set('pages', [
            'catalog' => [
                'home' => ['enabled' => false],
            ],
        ]);

        $this->expectException(HttpException::class);

        PageCatalog::abortUnlessEnabled('home', 403);
    }
}
