<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HobbyTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->header('Accept-Language', 'en');

        return [
            'slug' => $this->slug,
            'name' => $locale === 'ar' ? $this->name_ar : $this->name_en,
            'icon' => $this->icon,
            'color' => $this->color,
            'hobbies' => HobbyResource::collection($this->whenLoaded('hobbies')),
        ];
    }
}
