<?php

namespace Database\Factories;

use App\Models\HobbyType;
use Illuminate\Database\Eloquent\Factories\Factory;

class HobbyTypeFactory extends Factory
{
    protected $model = HobbyType::class;

    public function definition(): array
    {
        return [
            'slug' => $this->faker->slug(),
            'name_en' => $this->faker->word(),
            'name_ar' => $this->faker->word(),
            'icon' => $this->faker->word(),
            'color' => $this->faker->hexColor(),
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
