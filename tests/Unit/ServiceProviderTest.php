<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Tests\Unit;

use Banulakwin\PageBuilder\Console\SyncPageContent;
use Banulakwin\PageBuilder\Services\PageService;
use Banulakwin\PageBuilder\Support\FieldResolver;
use Banulakwin\PageBuilder\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ServiceProviderTest extends TestCase
{
    #[Test]
    public function it_registers_page_service(): void
    {
        $this->assertInstanceOf(
            PageService::class,
            app(PageService::class)
        );
    }

    #[Test]
    public function it_registers_field_resolver(): void
    {
        $this->assertInstanceOf(
            FieldResolver::class,
            app(FieldResolver::class)
        );
    }

    #[Test]
    public function it_publishes_config_files(): void
    {
        $this->assertFileExists(__DIR__ . '/../../config/page-builder.php');
        $this->assertFileExists(__DIR__ . '/../../config/pages.php');
    }

    #[Test]
    public function it_has_migration_files(): void
    {
        $migrationFiles = glob(__DIR__ . '/../../database/migrations/*_create_page_contents_table.php');
        $this->assertNotEmpty($migrationFiles);
    }

    #[Test]
    public function it_registers_sync_command_class(): void
    {
        $this->assertTrue(class_exists(SyncPageContent::class));
    }
}
