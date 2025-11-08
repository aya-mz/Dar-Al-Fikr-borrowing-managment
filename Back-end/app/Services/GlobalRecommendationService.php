<?php

namespace App\Services;

use App\Models\Book;
use App\Models\FikrBCard;
use Illuminate\Support\Collection;

class GlobalRecommendationService
{
    public function mostPopular(int $limit = 10): Collection
    {
        $allBooks = FikrBCard::pluck('BID');

        if ($allBooks->isEmpty()) {
            return collect();
        }

        $popularBookIds = $allBooks
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take($limit);

        return Book::whereIn('id', $popularBookIds)->get();
    }
}
