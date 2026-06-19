<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'role' => $this->role,
            'location' => $this->location,
            'email' => $this->email,
            'phone' => $this->phone,
            'linkedIn' => $this->linked_in,
            'github' => $this->github,
            'whatsapp' => $this->whatsapp,
            'resumeUrl' => $this->resume_url,
            'idCardSubtitle' => $this->id_card_subtitle,
            'stats' => StatResource::collection($this->whenLoaded('stats')),
            'stackTags' => $this->whenLoaded('tags', fn () => $this->tags->pluck('tag_name')),
        ];
    }
}
