<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Font;
use App\Observers\Concerns\ClearsCacheTags;

class FontObserver
{
    use ClearsCacheTags;

    /** @return array<int, string> */
    protected function cacheTags(): array
    {
        return ['fonts'];
    }
}
