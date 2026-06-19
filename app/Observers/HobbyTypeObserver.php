<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\HobbyType;
use App\Observers\Concerns\ClearsCacheTags;

class HobbyTypeObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['hobbies'];
    }
}
