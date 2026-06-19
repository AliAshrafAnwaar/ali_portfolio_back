<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'role',
        'location',
        'email',
        'phone',
        'linked_in',
        'github',
        'whatsapp',
        'resume_url',
        'id_card_subtitle',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** @return HasMany<Stat, $this> */
    public function stats(): HasMany
    {
        return $this->hasMany(Stat::class)->orderBy('sort_order');
    }

    /** @return HasMany<ProfileTag, $this> */
    public function tags(): HasMany
    {
        return $this->hasMany(ProfileTag::class)->orderBy('sort_order');
    }
}
