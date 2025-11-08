<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BorrowingHistory;
use App\Models\FikrBCard;
use Illuminate\Support\Collection;

class RecommendationService
{
    public function recommend($userId, $limit = 5): Collection
    {
        $userBooks = BorrowingHistory::where('user_id', $userId)
            ->pluck('book_id')
            ->unique()
            ->toArray();

        if (empty($userBooks)) {
            return collect(); 
        }

        $relatedBooks = FikrBCard::whereIn('BID', $userBooks)
            ->pluck('user_id');

        $coOccurringBooks = FikrBCard::whereIn('user_id', $relatedBooks)
            ->whereNotIn('BID', $userBooks) 
            ->pluck('BID');

        $recommendedBookIds = $coOccurringBooks
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take($limit);

        return Book::whereIn('id', $recommendedBookIds)->get();
    }
}
