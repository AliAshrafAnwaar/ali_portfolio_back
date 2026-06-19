<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\SkillCategory;
use App\Observers\Concerns\ClearsCacheTags;

class SkillCategoryObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['portfolio', 'skills'];
    }
}
