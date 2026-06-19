<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Stat;
use App\Observers\Concerns\ClearsCacheTags;

class StatObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['portfolio', 'profile'];
    }
}
