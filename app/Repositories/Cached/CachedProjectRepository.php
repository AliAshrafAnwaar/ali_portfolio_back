<?php

declare(strict_types=1);

namespace App\Repositories\Cached;

use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class CachedProjectRepository extends CachedRepository implements ProjectRepositoryInterface
{
    private const TTL = 3600;

    /** @var array<int, string> */
    private const TAGS = ['portfolio', 'projects'];

    public function __construct(
        private ProjectRepositoryInterface $repository,
    ) {
    }

    public function allWithTechnologies(): Collection
    {
        return $this->taggedCache(self::TAGS)->remember(
            'projects.all',
            self::TTL,
            fn () => $this->repository->allWithTechnologies()
        );
    }
}
