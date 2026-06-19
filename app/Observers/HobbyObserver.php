<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Hobby;
use App\Observers\Concerns\ClearsCacheTags;

class HobbyObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['hobbies'];
    }
}
