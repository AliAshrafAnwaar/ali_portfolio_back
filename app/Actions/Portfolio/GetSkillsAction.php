<?php

declare(strict_types=1);

namespace App\Actions\Portfolio;

use App\Repositories\Contracts\SkillRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class GetSkillsAction
{
    public function __construct(
        private SkillRepositoryInterface $skillRepository,
    ) {
    }

    public function execute(): Collection
    {
        return $this->skillRepository->allWithTags();
    }
}
