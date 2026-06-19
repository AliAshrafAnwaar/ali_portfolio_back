<?php

declare(strict_types=1);

namespace App\Repositories\Cached;

use App\Repositories\Contracts\FontRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class CachedFontRepository extends CachedRepository implements FontRepositoryInterface
{
    private const TTL = 3600;

    /** @var array<int, string> */
    private const TAGS = ['fonts'];

    public function __construct(
        private FontRepositoryInterface $repository,
    ) {
    }

    public function allActive(): Collection
    {
        return $this->taggedCache(self::TAGS)->remember(
            'fonts.all',
            self::TTL,
            fn () => $this->repository->allActive()
        );
    }

    public function activeBodyFonts(): Collection
    {
        return $this->taggedCache(self::TAGS)->remember(
            'fonts.body',
            self::TTL,
            fn () => $this->repository->activeBodyFonts()
        );
    }

    public function activeHeadingFonts(): Collection
    {
        return $this->taggedCache(self::TAGS)->remember(
            'fonts.heading',
            self::TTL,
            fn () => $this->repository->activeHeadingFonts()
        );
    }
}
