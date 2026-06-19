<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkillCategory extends Model
{
    protected $fillable = [
        'category_key',
        'name_en',
        'name_ar',
        'sort_order',
    ];

    /** @return HasMany<SkillTag, $this> */
    public function tags(): HasMany
    {
        return $this->hasMany(SkillTag::class)->orderBy('sort_order');
    }

    /**
     * @param  Builder<SkillCategory>  $query
     * @return Builder<SkillCategory>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}
