<?php

declare(strict_types=1);

namespace App\Observers\Concerns;

use Illuminate\Support\Facades\Cache;

trait ClearsCacheTags
{
    /** @return array<int, string> */
    abstract protected function cacheTags(): array;

    public function saved(): void
    {
        $this->flush();
    }

    public function deleted(): void
    {
        $this->flush();
    }

    public function restored(): void
    {
        $this->flush();
    }

    protected function flush(): void
    {
        $store = Cache::store();

        if (method_exists($store, 'tags')) {
            $store->tags($this->cacheTags())->flush();
        } else {
            Cache::flush();
        }
    }
}
