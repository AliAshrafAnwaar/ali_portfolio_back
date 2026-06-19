<?php

namespace Database\Factories;

use App\Models\Hobby;
use App\Models\HobbyType;
use Illuminate\Database\Eloquent\Factories\Factory;

class HobbyFactory extends Factory
{
    protected $model = Hobby::class;

    public function definition(): array
    {
        return [
            'hobby_type_id' => HobbyType::factory(),
            'title' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'image_url' => $this->faker->url(),
            'details' => null,
            'is_active' => true,
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
