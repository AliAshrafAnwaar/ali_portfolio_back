<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface ExperienceRepositoryInterface
{
    public function allOrdered(): Collection;
}
