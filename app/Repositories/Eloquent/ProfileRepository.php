<?php

namespace App\Repositories\Eloquent;

use App\Models\Profile;
use App\Repositories\Contracts\ProfileRepositoryInterface;

class ProfileRepository implements ProfileRepositoryInterface
{
    public function getActive(): ?Profile
    {
        return Profile::with(['stats', 'tags'])
            ->where('is_active', true)
            ->first();
    }
}
