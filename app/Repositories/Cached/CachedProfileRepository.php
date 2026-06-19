<?php

declare(strict_types=1);

namespace App\Repositories\Cached;

use App\Models\Profile;
use App\Repositories\Contracts\ProfileRepositoryInterface;

readonly class CachedProfileRepository extends CachedRepository implements ProfileRepositoryInterface
{
    private const TTL = 3600;

    /** @var array<int, string> */
    private const TAGS = ['portfolio', 'profile'];

    public function __construct(
        private ProfileRepositoryInterface $repository,
    ) {
    }

    public function getActive(): ?Profile
    {
        return $this->taggedCache(self::TAGS)->remember(
            'profile.active',
            self::TTL,
            fn () => $this->repository->getActive()
        );
    }
}
