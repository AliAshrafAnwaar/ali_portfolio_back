<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'company',
        'period',
        'role',
        'description',
        'type',
        'sort_order',
    ];

    protected $casts = [
        'type' => 'string',
    ];

    /**
     * @param  Builder<Experience>  $query
     * @return Builder<Experience>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}
