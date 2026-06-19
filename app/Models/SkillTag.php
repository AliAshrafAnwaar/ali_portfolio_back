<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkillTag extends Model
{
    protected $fillable = [
        'skill_category_id',
        'label',
        'warm',
        'sort_order',
    ];

    protected $casts = [
        'warm' => 'boolean',
    ];

    /** @return BelongsTo<SkillCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(SkillCategory::class, 'skill_category_id');
    }
}
