<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'slug' => $this->faker->slug(),
            'index' => $this->faker->numberBetween(1, 100),
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'url' => $this->faker->url(),
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
