<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::factory()->count(15)->create();

        for ($i = 0; $i < 4; $i++) {
            Borrowing::create([
                'book_id' => $books[$i]->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => 'STU-100' . $i,
                'borrowed_at' => now()->subDays(14)->toDateString(),
                'due_date' => now()->subDays(5)->toDateString(),
                'returned_at' => null,
            ]);

            $books[$i]->decrement('copies_available');
        }

        for ($i = 4; $i < 7; $i++) {
            Borrowing::create([
                'book_id' => $books[$i]->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => 'STU-200' . $i,
                'borrowed_at' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'returned_at' => null,
            ]);

            $books[$i]->decrement('copies_available');
        }

        for ($i = 7; $i < 10; $i++) {
            Borrowing::create([
                'book_id' => $books[$i]->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => 'STU-300' . $i,
                'borrowed_at' => now()->subDays(10)->toDateString(),
                'due_date' => now()->subDays(3)->toDateString(),
                'returned_at' => now()->subDays(2)->toDateString(),
            ]);
        }
    }
}