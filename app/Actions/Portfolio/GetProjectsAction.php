<?php

declare(strict_types=1);

namespace App\Actions\Portfolio;

use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class GetProjectsAction
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository,
    ) {
    }

    public function execute(): Collection
    {
        return $this->projectRepository->allWithTechnologies();
    }
}
