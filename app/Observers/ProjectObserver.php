<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Project;
use App\Observers\Concerns\ClearsCacheTags;

class ProjectObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['portfolio', 'projects'];
    }
}
