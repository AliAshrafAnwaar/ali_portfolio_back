<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FontResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'family' => $this->family,
            'displayName' => $this->display_name,
            'isActive' => $this->is_active,
            'isHeadingFont' => $this->is_heading_font,
            'isBodyFont' => $this->is_body_font,
            'isMonoFont' => $this->is_mono_font,
            'googleFontsFamily' => $this->google_fonts_family,
        ];
    }
}
