<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Font extends Model
{
    protected $fillable = [
        'family',
        'display_name',
        'is_active',
        'is_heading_font',
        'is_body_font',
        'is_mono_font',
        'google_fonts_family',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_heading_font' => 'boolean',
        'is_body_font' => 'boolean',
        'is_mono_font' => 'boolean',
    ];

    /**
     * @param  Builder<Font>  $query
     * @return Builder<Font>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Font>  $query
     * @return Builder<Font>
     */
    public function scopeBodyFonts(Builder $query): Builder
    {
        return $query->where('is_body_font', true);
    }

    /**
     * @param  Builder<Font>  $query
     * @return Builder<Font>
     */
    public function scopeHeadingFonts(Builder $query): Builder
    {
        return $query->where('is_heading_font', true);
    }
}
