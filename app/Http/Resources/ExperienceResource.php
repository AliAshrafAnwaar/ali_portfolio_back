<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExperienceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            'company' => $this->company,
            'period' => $this->period,
            'role' => $this->role,
            'description' => $this->description,
            'type' => $this->type === 'full_time' ? 'fullTime' : 'freelance',
        ];
    }
}
