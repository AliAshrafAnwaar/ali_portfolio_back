<?php

namespace App\Repositories\Eloquent;

use App\Models\Font;
use App\Repositories\Contracts\FontRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class FontRepository implements FontRepositoryInterface
{
    public function allActive(): Collection
    {
        return Font::active()->orderBy('sort_order')->get();
    }

    public function activeBodyFonts(): Collection
    {
        return Font::active()->bodyFonts()->orderBy('sort_order')->get();
    }

    public function activeHeadingFonts(): Collection
    {
        return Font::active()->headingFonts()->orderBy('sort_order')->get();
    }
}
