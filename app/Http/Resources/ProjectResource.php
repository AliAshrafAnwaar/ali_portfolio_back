<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->slug,
            'index' => $this->index,
            'name' => $this->name,
            'description' => $this->description,
            'url' => $this->url,
            'tech' => $this->whenLoaded('technologies', fn () => $this->technologies->pluck('tech_name')),
        ];
    }
}
