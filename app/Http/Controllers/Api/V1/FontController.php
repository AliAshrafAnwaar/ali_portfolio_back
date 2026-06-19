<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\Font\GetAllFontsAction;
use App\Actions\Font\GetBodyFontsAction;
use App\Actions\Font\GetHeadingFontsAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\FontResource;
use App\Traits\HandlesApiExceptions;
use Illuminate\Http\JsonResponse;

class FontController extends Controller
{
    use HandlesApiExceptions;

    public function __construct(
        private readonly GetAllFontsAction $getAllFontsAction,
        private readonly GetBodyFontsAction $getBodyFontsAction,
        private readonly GetHeadingFontsAction $getHeadingFontsAction,
    ) {
    }

    /**
     * Return all active fonts.
     */
    public function index(): JsonResponse
    {
        return $this->handle(function () {
            return response()->json(FontResource::collection($this->getAllFontsAction->execute()));
        });
    }

    /**
     * Return body fonts only.
     */
    public function bodyFonts(): JsonResponse
    {
        return $this->handle(function () {
            return response()->json(FontResource::collection($this->getBodyFontsAction->execute()));
        });
    }

    /**
     * Return heading fonts only.
     */
    public function headingFonts(): JsonResponse
    {
        return $this->handle(function () {
            return response()->json(FontResource::collection($this->getHeadingFontsAction->execute()));
        });
    }
}
