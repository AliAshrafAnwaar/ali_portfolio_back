<?php

declare(strict_types=1);

namespace App\Repositories\Cached;

use App\Repositories\Contracts\ExperienceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class CachedExperienceRepository extends CachedRepository implements ExperienceRepositoryInterface
{
    private const TTL = 3600;

    /** @var array<int, string> */
    private const TAGS = ['portfolio', 'experience'];

    public function __construct(
        private ExperienceRepositoryInterface $repository,
    ) {
    }

    public function allOrdered(): Collection
    {
        return $this->taggedCache(self::TAGS)->remember(
            'experience.all',
            self::TTL,
            fn () => $this->repository->allOrdered()
        );
    }
}
