<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface
{
    public function allWithTechnologies(): Collection;
}
