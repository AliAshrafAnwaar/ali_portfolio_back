<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hobby extends Model
{
    protected $fillable = [
        'hobby_type_id',
        'title',
        'description',
        'image_url',
        'details',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'details' => 'array',
        'is_active' => 'boolean',
    ];

    /** @return BelongsTo<HobbyType, $this> */
    public function type(): BelongsTo
    {
        return $this->belongsTo(HobbyType::class, 'hobby_type_id');
    }
}
