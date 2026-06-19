<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HobbyType extends Model
{
    protected $fillable = [
        'slug',
        'name_en',
        'name_ar',
        'icon',
        'color',
        'sort_order',
    ];

    /** @return HasMany<Hobby, $this> */
    public function hobbies(): HasMany
    {
        return $this->hasMany(Hobby::class)->orderBy('sort_order');
    }

    /**
     * @param  Builder<HobbyType>  $query
     * @return Builder<HobbyType>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}
