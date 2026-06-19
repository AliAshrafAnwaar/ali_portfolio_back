<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortfolioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'profile' => new ProfileResource($this->profile),
            'skills' => SkillCategoryResource::collection($this->skills),
            'projects' => ProjectResource::collection($this->projects),
            'experience' => ExperienceResource::collection($this->experience),
            'hobbies' => HobbyTypeResource::collection($this->hobbies),
        ];
    }
}
