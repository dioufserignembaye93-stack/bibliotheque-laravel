<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'member_id' => Member::factory(),
            'loaned_at' => fake()->dateTimeBetween('-2 months', 'now'),
            'returned_at' => fake()->optional(0.5)->dateTimeBetween('-1 month', 'now'),
        ];
    }
}