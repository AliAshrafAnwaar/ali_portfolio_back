<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\ProfileTag;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileTagFactory extends Factory
{
    protected $model = ProfileTag::class;

    public function definition(): array
    {
        return [
            'profile_id' => Profile::factory(),
            'tag_name' => $this->faker->word(),
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
