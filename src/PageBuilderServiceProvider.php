<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder;

use Banulakwin\PageBuilder\Console\SyncPageContent;
use Banulakwin\PageBuilder\Http\Middleware\EnsurePageBuilderPageIsEnabled;
use Banulakwin\PageBuilder\Services\PageService;
use Banulakwin\PageBuilder\Support\FieldResolver;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

final class PageBuilderServiceProvider extends ServiceProvider
{
    private function registerPublishing(): void
    {
        $this->publishes([
            __DIR__ . '/../config/pages.php' => config_path('pages.php'),
        ], 'page-config');

        $this->publishes([
            __DIR__ . '/../config/page-builder.php' => config_path('page-builder.php'),
        ], 'page-builder-config');

        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'page-builder-migrations');
    }

    private function registerMigrations(): void
    {
        if (! (bool) config('page-builder.register_migrations', true)) {
            return;
        }

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    private function registerRouteMiddleware(Application $app): void
    {
        if (! $app->bound('router')) {
            return;
        }

        $alias = (string) config('page-builder.middleware_alias', 'page-builder');
        if ($alias === '') {
            return;
        }

        $router = $app->make(Router::class);
        $router->aliasMiddleware($alias, EnsurePageBuilderPageIsEnabled::class);
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/page-builder.php', 'page-builder');
        $this->mergeConfigFrom(__DIR__ . '/../config/pages.php', 'pages');

        $this->app->singleton(PageService::class);
        $this->app->singleton(FieldResolver::class);
    }

    public function boot(): void
    {
        $this->registerPublishing();
        $this->registerMigrations();
        $this->registerRouteMiddleware($this->app);

        if ($this->app->runningInConsole()) {
            $this->commands([
                SyncPageContent::class,
            ]);
        }
    }
}
