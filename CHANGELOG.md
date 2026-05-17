# Changelog

All notable changes to `banulakwin/laravel-page-builder` will be documented in this file.

## 1.0.0 — 2026-05-17

### Added
- File-based page definitions via `PageRegistry` (default path `app/Cms/Pages/*.php`).
- `php artisan page:sync` loads from `PageRegistry::all()`; optional registry cache.
- Fallback when no page files exist: `config('pages.definitions', [])`.
- Page catalog with per-page `enabled` flags, `PageCatalog`, `PageService::getPageWhenEnabled()`, helpers, and route middleware.
- Configurable `pages_path`, upload disk, and migration registration.
- Dynamic field types: text, textarea, url, image, repeater, group with unlimited nesting.
- `FieldResolver` for recursive request-to-DB field saving with image upload support.
- `PageContent` model with soft deletes.
- Publish tags: `page-config`, `page-builder-config`, `page-builder-migrations`.
- PHPUnit test suite with Orchestra Testbench.
- GitHub Actions CI workflow (tests, Pint, PHPStan).
- Laravel Pint code style configuration.
- PHPStan static analysis (level max).
