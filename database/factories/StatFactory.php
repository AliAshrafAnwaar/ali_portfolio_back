<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\Stat;
use Illuminate\Database\Eloquent\Factories\Factory;

class StatFactory extends Factory
{
    protected $model = Stat::class;

    public function definition(): array
    {
        return [
            'profile_id' => Profile::factory(),
            'value' => $this->faker->numberBetween(1, 20),
            'label_key' => $this->faker->word(),
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
