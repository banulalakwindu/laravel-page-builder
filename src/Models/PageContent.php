<?php

declare(strict_types=1);

namespace Banulakwin\PageBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $page
 * @property string $section
 * @property string $key
 * @property string|null $value
 * @property Carbon|null $deleted_at
 */
final class PageContent extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'page',
        'section',
        'key',
        'value',
    ];
}
