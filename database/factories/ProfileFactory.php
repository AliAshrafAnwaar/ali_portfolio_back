<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'role' => $this->faker->jobTitle(),
            'location' => $this->faker->city(),
            'email' => $this->faker->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'linked_in' => $this->faker->url(),
            'github' => $this->faker->url(),
            'whatsapp' => $this->faker->phoneNumber(),
            'resume_url' => $this->faker->url(),
            'id_card_subtitle' => $this->faker->sentence(),
            'is_active' => true,
        ];
    }
}
