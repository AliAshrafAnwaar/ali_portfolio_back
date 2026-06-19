<?php

declare(strict_types=1);

namespace App\Actions\Portfolio;

use App\Repositories\Contracts\ExperienceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class GetExperienceAction
{
    public function __construct(
        private ExperienceRepositoryInterface $experienceRepository,
    ) {
    }

    public function execute(): Collection
    {
        return $this->experienceRepository->allOrdered();
    }
}
