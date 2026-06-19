<?php

declare(strict_types=1);

namespace App\Actions\Portfolio;

use App\Exceptions\ProfileNotFoundException;
use App\Models\Profile;
use App\Repositories\Contracts\ProfileRepositoryInterface;

readonly class GetProfileAction
{
    public function __construct(
        private ProfileRepositoryInterface $profileRepository,
    ) {
    }

    /**
     * @throws ProfileNotFoundException
     */
    public function execute(): Profile
    {
        $profile = $this->profileRepository->getActive();

        if (! $profile) {
            throw new ProfileNotFoundException();
        }

        return $profile;
    }
}
