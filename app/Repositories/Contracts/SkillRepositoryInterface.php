<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface SkillRepositoryInterface
{
    public function allWithTags(): Collection;
}
