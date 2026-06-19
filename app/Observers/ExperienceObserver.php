<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Experience;
use App\Observers\Concerns\ClearsCacheTags;

class ExperienceObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['portfolio', 'experience'];
    }
}
