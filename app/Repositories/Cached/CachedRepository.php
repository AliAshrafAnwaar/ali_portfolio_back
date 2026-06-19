<?php

declare(strict_types=1);

namespace App\Repositories\Cached;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

abstract readonly class CachedRepository
{
    /**
     * @param  array<int, string>  $tags
     */
    protected function taggedCache(array $tags): Repository
    {
        $store = Cache::store();

        return method_exists($store, 'tags')
            ? $store->tags($tags)
            : $store;
    }
}
