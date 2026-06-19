<?php

namespace Database\Factories;

use App\Models\SkillCategory;
use App\Models\SkillTag;
use Illuminate\Database\Eloquent\Factories\Factory;

class SkillTagFactory extends Factory
{
    protected $model = SkillTag::class;

    public function definition(): array
    {
        return [
            'skill_category_id' => SkillCategory::factory(),
            'label' => $this->faker->word(),
            'warm' => $this->faker->boolean(),
            'sort_order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
