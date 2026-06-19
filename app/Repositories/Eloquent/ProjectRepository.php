<?php

namespace App\Repositories\Eloquent;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function allWithTechnologies(): Collection
    {
        return Project::with('technologies')
            ->ordered()
            ->get();
    }
}
