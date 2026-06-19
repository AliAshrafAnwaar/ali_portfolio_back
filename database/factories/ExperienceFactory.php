<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExperienceFactory extends Factory
{
    protected $model = Experience::class;

    public function definition(): array
    {
        return [
            'company' => $this->faker->company(),
            'period' => $this->faker->word(),
            'role' => $this->faker->jobTitle(),
            'description' => $this->faker->paragraph(),
            'type' => $this->faker->randomElement(['work', 'education']),
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
