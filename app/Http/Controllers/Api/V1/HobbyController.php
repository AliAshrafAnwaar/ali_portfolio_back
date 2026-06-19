<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\Hobby\GetAllHobbiesAction;
use App\Actions\Hobby\GetHobbyBySlugAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\HobbyTypeResource;
use App\Traits\HandlesApiExceptions;
use Illuminate\Http\JsonResponse;

class HobbyController extends Controller
{
    use HandlesApiExceptions;

    public function __construct(
        private readonly GetAllHobbiesAction $getAllHobbiesAction,
        private readonly GetHobbyBySlugAction $getHobbyBySlugAction,
    ) {
    }

    /**
     * Return all hobby types with their hobbies.
     */
    public function index(): JsonResponse
    {
        return $this->handle(function () {
            return response()->json(HobbyTypeResource::collection($this->getAllHobbiesAction->execute()));
        });
    }

    /**
     * Return a specific hobby type with its hobbies.
     */
    public function show(string $slug): JsonResponse
    {
        return $this->handle(function () use ($slug) {
            return response()->json(new HobbyTypeResource($this->getHobbyBySlugAction->execute($slug)));
        });
    }
}
