<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\ProjectTechnology;
use App\Observers\Concerns\ClearsCacheTags;

class ProjectTechnologyObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['portfolio', 'projects'];
    }
}
