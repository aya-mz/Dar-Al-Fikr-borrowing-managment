<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\borrowBook;
use App\Models\Card;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorrowingHistorySeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();
        $books = Book::pluck('id')->toArray();
        $cards = Card::all();

        foreach ($cards as $card) {
            $start = Carbon::parse($card->start_date);
            $end   = Carbon::parse($card->end_date);

            $borrowCount = rand(1, 15); // عدد الاستعارات لكل بطاقة
            $usedPeriods = [];

            for ($i = 0; $i < $borrowCount; $i++) {
                // أصغر تاريخ استعارة = start_date
                $minBorrowDate = $start->copy();
                // أكبر تاريخ استعارة = أصغر بين end_date و اليوم
                $maxBorrowDate = $end->lt($today) ? $end : $today;

                if ($minBorrowDate->gt($maxBorrowDate)) {
                    continue;
                }

                $borrowingDate = Carbon::createFromTimestamp(
                    rand($minBorrowDate->timestamp, $maxBorrowDate->timestamp)
                );
                $returnDate = $borrowingDate->copy()->addDays(15);

                // تحقق من عدم التداخل
                $overlap = false;
                foreach ($usedPeriods as [$s, $e]) {
                    if ($borrowingDate->lte($e) && $returnDate->gte($s)) {
                        $overlap = true;
                        break;
                    }
                }
                if ($overlap) continue;

                $bookId = fake()->randomElement($books);
                // تحديد الحالة (قديمة OR شغالة حالياً)
                if ($returnDate->lt($today)) {
                    // استعارة قديمة وراجعة
                    $returned = 1;
                    $returnDateFinal = $returnDate->format('Y-m-d');
                } elseif ($borrowingDate->lte($today) && $returnDate->gte($today)) {
                    // استعارة شغالة حالياً
                    $returned = 0;
                    $returnDateFinal = null;
                    $bookId=fake()->randomElement(borrowBook::pluck('book_id')->toArray());
                } else {
                    continue; // ما بدنا مستقبلية
                }

                DB::table('borrowing_histories')->insert([
                    'user_id'        => $card->user_id,
                    'card_id'        => $card->id,
                    'book_id'        => $bookId,
                    'borrowing_date' => $borrowingDate->format('Y-m-d'),
                    'returned'       => $returned,
                    'return_date'    => $returnDateFinal,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                if ($returned === 0) {
                    // زيد عدد الكتب المستعارة حالياً
                    DB::table('borrow_books')
                        ->where('book_id', $bookId)
                        ->increment('borrow_quantity');
                }

                $usedPeriods[] = [$borrowingDate, $returnDate];
            }
        }
    }
}
