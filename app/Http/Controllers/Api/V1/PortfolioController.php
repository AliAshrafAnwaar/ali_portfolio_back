<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\Portfolio\GetExperienceAction;
use App\Actions\Portfolio\GetFullPortfolioAction;
use App\Actions\Portfolio\GetProfileAction;
use App\Actions\Portfolio\GetProjectsAction;
use App\Actions\Portfolio\GetSkillsAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\ExperienceResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\SkillCategoryResource;
use App\Traits\HandlesApiExceptions;
use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    use HandlesApiExceptions;

    public function __construct(
        private readonly GetFullPortfolioAction $getFullPortfolioAction,
        private readonly GetProfileAction $getProfileAction,
        private readonly GetSkillsAction $getSkillsAction,
        private readonly GetProjectsAction $getProjectsAction,
        private readonly GetExperienceAction $getExperienceAction,
    ) {
    }

    /**
     * Return the full portfolio data (profile + skills + projects + experience).
     */
    public function index(): JsonResponse
    {
        return $this->handle(function () {
            $data = $this->getFullPortfolioAction->execute();

            return response()->json([
                'profile' => new ProfileResource($data['profile']),
                'skills' => SkillCategoryResource::collection($data['skills']),
                'projects' => ProjectResource::collection($data['projects']),
                'experience' => ExperienceResource::collection($data['experience']),
            ]);
        });
    }

    /**
     * Return profile only.
     */
    public function profile(): JsonResponse
    {
        return $this->handle(function () {
            $profile = $this->getProfileAction->execute();

            return response()->json(new ProfileResource($profile));
        });
    }

    /**
     * Return skills with categories.
     */
    public function skills(): JsonResponse
    {
        return $this->handle(function () {
            $skills = $this->getSkillsAction->execute();

            return response()->json(SkillCategoryResource::collection($skills));
        });
    }

    /**
     * Return projects.
     */
    public function projects(): JsonResponse
    {
        return $this->handle(function () {
            $projects = $this->getProjectsAction->execute();

            return response()->json(ProjectResource::collection($projects));
        });
    }

    /**
     * Return experience entries.
     */
    public function experience(): JsonResponse
    {
        return $this->handle(function () {
            $experience = $this->getExperienceAction->execute();

            return response()->json(ExperienceResource::collection($experience));
        });
    }
}
