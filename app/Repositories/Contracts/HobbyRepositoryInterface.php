<?php

namespace App\Repositories\Contracts;

use App\Models\HobbyType;
use Illuminate\Database\Eloquent\Collection;

interface HobbyRepositoryInterface
{
    public function allWithHobbies(): Collection;

    public function findBySlug(string $slug): ?HobbyType;
}
