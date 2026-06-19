<?php

declare(strict_types=1);

namespace App\Actions\Hobby;

use App\Exceptions\HobbyTypeNotFoundException;
use App\Models\HobbyType;
use App\Repositories\Contracts\HobbyRepositoryInterface;

readonly class GetHobbyBySlugAction
{
    public function __construct(
        private HobbyRepositoryInterface $hobbyRepository,
    ) {
    }

    /**
     * @throws HobbyTypeNotFoundException
     */
    public function execute(string $slug): HobbyType
    {
        $hobbyType = $this->hobbyRepository->findBySlug($slug);

        if (! $hobbyType) {
            throw new HobbyTypeNotFoundException();
        }

        return $hobbyType;
    }
}
