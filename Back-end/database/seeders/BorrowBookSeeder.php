<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorrowBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bookIds = DB::table('books')->pluck('id')->shuffle()->take(100);

        foreach ($bookIds as $bookId) {
            $totalQuantity = rand(1, 10);

            DB::table('borrow_books')->insert([
                'book_id' => $bookId,
                'total_quantity' => $totalQuantity,
                'borrow_quantity' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
