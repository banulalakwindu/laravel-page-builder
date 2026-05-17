<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Tests\Unit;

use Banulakwin\PageBuilder\Models\PageContent;
use Banulakwin\PageBuilder\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class PageContentModelTest extends TestCase
{
    #[Test]
    public function it_creates_record(): void
    {
        $record = PageContent::create([
            'page' => 'home',
            'section' => 'hero',
            'key' => 'title',
            'value' => 'Welcome',
        ]);

        $this->assertDatabaseHas('page_contents', [
            'page' => 'home',
            'section' => 'hero',
            'key' => 'title',
            'value' => 'Welcome',
        ]);
    }

    #[Test]
    public function it_uses_soft_deletes(): void
    {
        $record = PageContent::create([
            'page' => 'home',
            'section' => 'hero',
            'key' => 'title',
            'value' => 'Welcome',
        ]);

        $record->delete();

        $this->assertSoftDeleted('page_contents', ['id' => $record->id]);
    }

    #[Test]
    public function it_restores_soft_deleted_record(): void
    {
        $record = PageContent::create([
            'page' => 'home',
            'section' => 'hero',
            'key' => 'title',
            'value' => 'Welcome',
        ]);

        $record->delete();
        $record->restore();

        $this->assertNotSoftDeleted('page_contents', ['id' => $record->id]);
    }

    #[Test]
    public function it_has_correct_fillable_attributes(): void
    {
        $this->assertEquals(
            ['page', 'section', 'key', 'value'],
            (new PageContent)->getFillable()
        );
    }
}
