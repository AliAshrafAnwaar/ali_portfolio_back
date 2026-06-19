<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\ProfileTag;
use App\Observers\Concerns\ClearsCacheTags;

class ProfileTagObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['portfolio', 'profile'];
    }
}
