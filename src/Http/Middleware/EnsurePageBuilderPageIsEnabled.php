<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Http\Middleware;

use Banulakwin\PageBuilder\Support\PageCatalog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsurePageBuilderPageIsEnabled
{
    /**
     * @param  Closure(Request): Response  $next
     * @param  string  $page  Page slug (same as `app/Cms/Pages/{slug}.php` without `.php`)
     * @param  string|null  $httpStatus  Optional HTTP status when disabled (default 404)
     */
    public function handle(Request $request, Closure $next, string $page, ?string $httpStatus = null): Response
    {
        $code = $httpStatus !== null && $httpStatus !== '' ? (int) $httpStatus : 404;
        PageCatalog::abortUnlessEnabled($page, $code);

        return $next($request);
    }
}
