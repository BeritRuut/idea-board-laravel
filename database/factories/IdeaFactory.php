<?php

namespace Database\Factories;

use App\Enums\IdeaStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class IdeaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(IdeaStatus::cases())->value,
            'links' => [],
        ];
    }
}
