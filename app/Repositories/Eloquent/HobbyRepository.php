<?php

namespace App\Repositories\Eloquent;

use App\Models\HobbyType;
use App\Repositories\Contracts\HobbyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class HobbyRepository implements HobbyRepositoryInterface
{
    public function allWithHobbies(): Collection
    {
        return HobbyType::with(['hobbies' => fn ($q) => $q->where('is_active', true)])
            ->ordered()
            ->get();
    }

    public function findBySlug(string $slug): ?HobbyType
    {
        return HobbyType::with(['hobbies' => fn ($q) => $q->where('is_active', true)])
            ->where('slug', $slug)
            ->first();
    }
}
