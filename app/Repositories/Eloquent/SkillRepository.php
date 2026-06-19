<?php

namespace App\Repositories\Eloquent;

use App\Models\SkillCategory;
use App\Repositories\Contracts\SkillRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SkillRepository implements SkillRepositoryInterface
{
    public function allWithTags(): Collection
    {
        return SkillCategory::with('tags')
            ->ordered()
            ->get();
    }
}
