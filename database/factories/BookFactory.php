<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'summary' => fake()->paragraph(),
            'published_year' => fake()->numberBetween(1950, 2026),
            'author_id' => Author::factory(),
        ];
    }
}