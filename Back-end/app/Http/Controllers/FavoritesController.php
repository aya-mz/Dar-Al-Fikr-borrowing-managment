<?php

namespace App\Http\Controllers;

use App\Models\author;
use App\Models\book;
use App\Models\favorites;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritesController extends Controller
{
    public function addBook($ID){
        $user_id=Auth::user()->id;
        $book=book::query()->find($ID);
        if($book==null){
            return response()->json([
                'message'=>'This book is unfound..!',
                'data'=>0
            ],422);
        }
        $fav1=favorites::query()->where('user_id','=',$user_id)->where('book_id','=',$ID)->first();
        if($fav1!=null){
            return response()->json([
                'message'=>'This book is already in your favorite list..!',
                'data'=>0
            ]);            
        }
        $fav=favorites::query()->create([
            'user_id'=>$user_id,
            'book_id'=>$ID
        ]);
        return response()->json([
            'message'=>'This Boook has been added successfully to your favorites.',
            'data'=>$fav
        ]);
    }

    public function showFav(){
        $user_id=Auth::user()->id;
        $user=User::query()->find($user_id);
        $fb=$user->favorites;
        $favorite=[];
        foreach($fb as $fav){
            $book=book::query()->find($fav['book_id']);
            $author=$book->authors;
            $authors=[];
            foreach($author as $auth){
                $authors[]=author::query()->where('id','=',$auth['author_id'])->first(['id','AuthorNameA']);        
            }
            $favorite[]=[
                    'id' => $book->id,
                    'name' => $book->BookNameA,
                    'image'=>$book->BookPic,
                    'author' => $authors,
                    'category' => $book->categorys->pluck('CatName','category_id'),
            ];
        }
        if($favorite==[]){
            return response()->json([
                'message'=>'You did not add any book to your favorite..!',
                'data'=>0
            ]);
        }
        return response()->json([
            'message'=>'Your Favorite Book:',
            'data'=>$favorite
        ]);
    }

    public function deleteBook($ID){
        $user_id=Auth::user()->id;
        $book=book::query()->find($ID);
        if($book==null){
            return response()->json([
                'message'=>'This book is unfound..',
                'data'=>0
            ],422);
        }
        $fav=favorites::query()->where('user_id','=',$user_id)->where('book_id','=',$ID)->first();
        if($fav==null){
            return response()->json([
                'message'=>'This book is not in your favorite..',
                'data'=>0
            ],422);            
        }
        $F_id=$fav['id'];
        $fav->delete();
        $fav1=favorites::query()->find($F_id);
        if($fav1!=null){
            return response()->json([
                'message'=>'Your delete Operation has failed..',
                'data'=>$fav1
            ],422);
        }
        return response()->json([
            'message'=>'This Book has deleted from You Favorite successfully..',
            'data'=>0
        ]);
    }

    public function mostFavorite(){
        $allBooks = favorites::pluck('book_id');

        if ($allBooks->isEmpty()) {
            return collect();
        }

        $popularBookIds = $allBooks
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take(10);

        return response()->json([
            'message'=>'Must 10 Books has take favorite:',
            'data'=>Book::whereIn('id', $popularBookIds)->get()
        ]);
    }
}
