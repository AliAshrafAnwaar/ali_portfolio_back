<?php

namespace Database\Factories;

use App\Models\Font;
use Illuminate\Database\Eloquent\Factories\Factory;

class FontFactory extends Factory
{
    protected $model = Font::class;

    public function definition(): array
    {
        return [
            'family' => $this->faker->word(),
            'display_name' => $this->faker->word(),
            'is_active' => true,
            'is_heading_font' => false,
            'is_body_font' => false,
            'is_mono_font' => false,
            'google_fonts_family' => $this->faker->word(),
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
