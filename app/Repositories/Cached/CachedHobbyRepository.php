<?php

declare(strict_types=1);

namespace App\Repositories\Cached;

use App\Models\HobbyType;
use App\Repositories\Contracts\HobbyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class CachedHobbyRepository extends CachedRepository implements HobbyRepositoryInterface
{
    private const TTL = 3600;

    /** @var array<int, string> */
    private const TAGS = ['hobbies'];

    public function __construct(
        private HobbyRepositoryInterface $repository,
    ) {
    }

    public function allWithHobbies(): Collection
    {
        return $this->taggedCache(self::TAGS)->remember(
            'hobbies.all',
            self::TTL,
            fn () => $this->repository->allWithHobbies()
        );
    }

    public function findBySlug(string $slug): ?HobbyType
    {
        return $this->taggedCache(self::TAGS)->remember(
            "hobbies.{$slug}",
            self::TTL,
            fn () => $this->repository->findBySlug($slug)
        );
    }
}
