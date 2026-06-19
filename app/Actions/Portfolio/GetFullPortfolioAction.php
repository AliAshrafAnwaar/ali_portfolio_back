<?php

declare(strict_types=1);

namespace App\Actions\Portfolio;

use App\Exceptions\ProfileNotFoundException;
use App\Repositories\Contracts\ExperienceRepositoryInterface;
use App\Repositories\Contracts\ProfileRepositoryInterface;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Contracts\SkillRepositoryInterface;

readonly class GetFullPortfolioAction
{
    public function __construct(
        private ProfileRepositoryInterface $profileRepository,
        private SkillRepositoryInterface $skillRepository,
        private ProjectRepositoryInterface $projectRepository,
        private ExperienceRepositoryInterface $experienceRepository,
    ) {
    }

    /**
     * @return array<string, mixed>
     *
     * @throws ProfileNotFoundException
     */
    public function execute(): array
    {
        $profile = $this->profileRepository->getActive();

        if (! $profile) {
            throw new ProfileNotFoundException();
        }

        return [
            'profile' => $profile,
            'skills' => $this->skillRepository->allWithTags(),
            'projects' => $this->projectRepository->allWithTechnologies(),
            'experience' => $this->experienceRepository->allOrdered(),
        ];
    }
}
