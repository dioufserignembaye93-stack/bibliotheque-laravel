<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Author::all()->each(function (Author $author) {
            Book::factory(rand(1, 3))->create(['author_id' => $author->id]);
        });
    }
}