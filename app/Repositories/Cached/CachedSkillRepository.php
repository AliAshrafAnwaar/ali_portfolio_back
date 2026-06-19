<?php

declare(strict_types=1);

namespace App\Repositories\Cached;

use App\Repositories\Contracts\SkillRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class CachedSkillRepository extends CachedRepository implements SkillRepositoryInterface
{
    private const TTL = 3600;

    /** @var array<int, string> */
    private const TAGS = ['portfolio', 'skills'];

    public function __construct(
        private SkillRepositoryInterface $repository,
    ) {
    }

    public function allWithTags(): Collection
    {
        return $this->taggedCache(self::TAGS)->remember(
            'skills.all',
            self::TTL,
            fn () => $this->repository->allWithTags()
        );
    }
}
