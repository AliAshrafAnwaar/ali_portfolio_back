<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\SkillTag;
use App\Observers\Concerns\ClearsCacheTags;

class SkillTagObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['portfolio', 'skills'];
    }
}
