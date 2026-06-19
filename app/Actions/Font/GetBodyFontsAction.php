<?php

declare(strict_types=1);

namespace App\Actions\Font;

use App\Repositories\Contracts\FontRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

readonly class GetBodyFontsAction
{
    public function __construct(
        private FontRepositoryInterface $fontRepository,
    ) {
    }

    public function execute(): Collection
    {
        return $this->fontRepository->activeBodyFonts();
    }
}
