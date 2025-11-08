<?php

namespace App\Http\Controllers;

use App\Models\author;
use App\Models\book;
use App\Models\borrowingHistory;
use App\Services\CategoryRecommendationService;
use App\Services\GlobalRecommendationService;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    public function recommend(RecommendationService $recommendationService,GlobalRecommendationService $globalRecommendationService,CategoryRecommendationService $categoryRecommendationService){
        $id=Auth::user()->id;
        $books=[];
        $borrow=borrowingHistory::query()->where('user_id','=',$id)->first();
        if($borrow!=null){
            $recommen=$recommendationService->recommend($id,10);
            foreach($recommen as $allBook){    
                $author=$allBook->authors;
                $authors=[];
                foreach($author as $auth){
                    $authors[]=author::query()->where('id','=',$auth['author_id'])->first(['id','AuthorNameA']);        
                }
                //return $authors;
                $books[] =[ 
                        'id' => $allBook->id,
                        'name' => $allBook->BookNameA,
                        'image'=>$allBook->BookPic,
                        'author' => $authors,
                        'category' => $allBook->categorys->pluck('CatName','category_id'),
                ];
            }
            $categoryRecommend=$categoryRecommendationService->recommendByCategory($id,10);
            foreach($categoryRecommend as $allBook){    
                $author=$allBook->authors;
                $authors=[];
                foreach($author as $auth){
                    $authors[]=author::query()->where('id','=',$auth['author_id'])->first(['id','AuthorNameA']);        
                }
                //return $authors;
                $books[] =[ 
                        'id' => $allBook->id,
                        'name' => $allBook->BookNameA,
                        'image'=>$allBook->BookPic,
                        'author' => $authors,
                        'category' => $allBook->categorys->pluck('CatName','category_id'),
                ];
            }
        }
        else{
            $popularRecommend=$globalRecommendationService->mostPopular(10);
            foreach($popularRecommend as $allBook){    
                $author=$allBook->authors;
                $authors=[];
                foreach($author as $auth){
                    $authors[]=author::query()->where('id','=',$auth['author_id'])->first(['id','AuthorNameA']);        
                }
                //return $authors;
                $books[] =[ 
                        'id' => $allBook->id,
                        'name' => $allBook->BookNameA,
                        'image'=>$allBook->BookPic,
                        'author' => $authors,
                        'category' => $allBook->categorys->pluck('CatName','category_id'),
                    ];
            }
        }
        return response()->json([
            'message' => 'Our Recommendation Books:',
            'data' => $books
        ]);
    }

    public function mostBorrowing(){
        $allBooks = borrowingHistory::pluck('book_id');

        if ($allBooks->isEmpty()) {
            return collect();
        }

        $popularBookIds = $allBooks
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take(10);

        return response()->json([
            'message'=>'Must 10 Books has take borrowing:',
            'data'=>Book::whereIn('id', $popularBookIds)->get()
        ]);
    }
}
