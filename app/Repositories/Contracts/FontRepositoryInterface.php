<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface FontRepositoryInterface
{
    public function allActive(): Collection;

    public function activeBodyFonts(): Collection;

    public function activeHeadingFonts(): Collection;
}
