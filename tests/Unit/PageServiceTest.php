<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Tests\Unit;

use Banulakwin\PageBuilder\Models\PageContent;
use Banulakwin\PageBuilder\Services\PageService;
use Banulakwin\PageBuilder\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class PageServiceTest extends TestCase
{
    #[Test]
    public function it_returns_empty_array_when_no_rows_exist(): void
    {
        $result = app(PageService::class)->getPage('home');

        $this->assertEquals([], $result);
    }

    #[Test]
    public function it_groups_rows_by_section(): void
    {
        PageContent::create([
            'page' => 'home',
            'section' => 'hero',
            'key' => 'title',
            'value' => 'Welcome',
        ]);

        PageContent::create([
            'page' => 'home',
            'section' => 'hero',
            'key' => 'subtitle',
            'value' => 'Hello World',
        ]);

        $result = app(PageService::class)->getPage('home');

        $this->assertEquals([
            'hero' => [
                'subtitle' => 'Hello World',
                'title' => 'Welcome',
            ],
        ], $result);
    }

    #[Test]
    public function it_merges_common_page_with_specific_page(): void
    {
        PageContent::create([
            'page' => '__common',
            'section' => 'footer',
            'key' => 'copyright',
            'value' => '2026',
        ]);

        PageContent::create([
            'page' => 'home',
            'section' => 'hero',
            'key' => 'title',
            'value' => 'Home',
        ]);

        $result = app(PageService::class)->getPage('home');

        $this->assertArrayHasKey('footer', $result);
        $this->assertArrayHasKey('hero', $result);
        $this->assertEquals('2026', $result['footer']['copyright']);
        $this->assertEquals('Home', $result['hero']['title']);
    }

    #[Test]
    public function it_returns_single_section(): void
    {
        PageContent::create([
            'page' => 'home',
            'section' => 'hero',
            'key' => 'title',
            'value' => 'Welcome',
        ]);

        PageContent::create([
            'page' => 'home',
            'section' => 'features',
            'key' => 'items',
            'value' => '[]',
        ]);

        $result = app(PageService::class)->getSection('home', 'hero');

        $this->assertEquals(['title' => 'Welcome'], $result);
    }

    #[Test]
    public function it_returns_null_value_for_missing_field(): void
    {
        PageContent::create([
            'page' => 'home',
            'section' => 'hero',
            'key' => 'title',
            'value' => null,
        ]);

        $result = app(PageService::class)->getSection('home', 'hero');

        $this->assertEquals(['title' => null], $result);
    }
}
