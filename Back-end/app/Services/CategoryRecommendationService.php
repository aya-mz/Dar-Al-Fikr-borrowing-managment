<?php

namespace App\Services;

use App\Models\User;
use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Support\Collection;

class CategoryRecommendationService
{
    public function recommendByCategory($userId, $limit = 5): Collection
    {
        $userBooks = \App\Models\BorrowingHistory::where('user_id', $userId)
            ->pluck('book_id');

        if ($userBooks->isEmpty()) {
            return collect();
        }

        $categories = BookCategory::whereIn('book_id', $userBooks)
            ->pluck('category_id');

        if ($categories->isEmpty()) {
            return collect();
        }

        $recommendedBookIds = BookCategory::whereIn('category_id', $categories)
            ->whereNotIn('book_id', $userBooks) 
            ->pluck('book_id')
            ->unique()
            ->take($limit);

        return Book::whereIn('id', $recommendedBookIds)->get();
    }
}
