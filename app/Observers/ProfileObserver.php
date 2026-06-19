<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Profile;
use App\Observers\Concerns\ClearsCacheTags;

class ProfileObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['portfolio', 'profile'];
    }
}
