<?php

declare(strict_types=1);

namespace App\Actions\Hobby;

use App\Repositories\Contracts\HobbyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class GetAllHobbiesAction
{
    public function __construct(
        private HobbyRepositoryInterface $hobbyRepository,
    ) {
    }

    public function execute(): Collection
    {
        return $this->hobbyRepository->allWithHobbies();
    }
}
