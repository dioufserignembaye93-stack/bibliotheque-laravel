<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::all();
        $members = Member::all();

        \App\Models\Loan::factory(20)->create([
            'book_id' => fn () => $books->random()->id,
            'member_id' => fn () => $members->random()->id,
        ]);
    }
}