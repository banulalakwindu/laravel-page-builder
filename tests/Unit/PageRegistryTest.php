<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Tests\Unit;

use Banulakwin\PageBuilder\Support\PageRegistry;
use Banulakwin\PageBuilder\Tests\TestCase;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;

class PageRegistryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        PageRegistry::forgetCache();

        config()->set('page-builder.pages_path', __DIR__ . '/../fixtures/empty-pages');
        config()->set('pages', [
            'definitions' => [
                'test-page' => [
                    'sections' => [
                        'hero' => [
                            'fields' => [
                                'title' => [
                                    'type' => 'text',
                                    'default' => 'Hello',
                                    'rules' => ['required'],
                                    'label' => 'Title',
                                ],
                                'slides' => [
                                    'type' => 'repeater',
                                    'default' => [],
                                    'rules' => ['array'],
                                    'fields' => [
                                        'banner_image' => [
                                            'type' => 'image',
                                            'default' => null,
                                            'disk' => 'public',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'common_sections' => [
                'site-footer' => [
                    'fields' => [
                        'copyright' => [
                            'type' => 'text',
                            'default' => '2026',
                        ],
                    ],
                ],
            ],
        ]);
    }

    #[Test]
    public function it_returns_empty_sections_for_unknown_page(): void
    {
        $this->assertSame([], PageRegistry::sectionsForPage('___missing___'));
    }

    #[Test]
    public function it_loads_inline_definitions_when_pages_path_is_empty(): void
    {
        $sections = PageRegistry::sectionsForPage('test-page');

        $this->assertArrayHasKey('hero', $sections);
        $this->assertArrayHasKey('title', $sections['hero']['fields']);
    }

    #[Test]
    public function it_merges_common_sections_into_registry_all(): void
    {
        $all = PageRegistry::all();

        $this->assertArrayHasKey('test-page', $all);
        $this->assertArrayHasKey('__common', $all);
        $this->assertArrayHasKey('site-footer', $all['__common']['sections']);
    }

    #[Test]
    public function it_strips_defaults_and_rules_from_public_metadata(): void
    {
        $meta = PageRegistry::publicFieldMetadataBySection('test-page');

        $this->assertArrayHasKey('hero', $meta);
        $this->assertSame('text', $meta['hero']['title']['type']);
        $this->assertSame('Title', $meta['hero']['title']['label']);
        $this->assertArrayNotHasKey('default', $meta['hero']['title']);
        $this->assertArrayNotHasKey('rules', $meta['hero']['title']);

        $slides = $meta['hero']['slides'];
        $this->assertSame('repeater', $slides['type']);
        $this->assertArrayNotHasKey('default', $slides);
        $this->assertArrayNotHasKey('rules', $slides);

        $nested = $slides['fields']['banner_image'];
        $this->assertSame('image', $nested['type']);
        $this->assertSame('public', $nested['disk']);
        $this->assertArrayNotHasKey('default', $nested);
    }

    #[Test]
    public function it_validates_page_definition_shape(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("must contain a 'sections' array");

        PageRegistry::validate('bad', ['fields' => []]);
    }
}
