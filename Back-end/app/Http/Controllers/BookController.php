<?php

namespace App\Http\Controllers;

use App\Models\author;
use App\Models\book;
use App\Models\borrowBook;
use App\Models\category;
use App\Models\series;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BookController extends Controller
{
    public function showBooks(){
        $allBooks = Book::with(['authors', 'categorys'])->orderBy('id','desc')->get(); 
        foreach($allBooks as $allBook){    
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
        return response()->json([
            'message' => 'Our Books:',
            'data' => $books
        ]);
    }

    public function showBook($ID){
        $book=book::query()->find($ID);
        if($book==null){
            return response()->json([
                'message'=>'This book is not found..!',
                'data'=>0
            ],422);
        }
        $author=$book->authors;
        $authors=[];
        foreach($author as $auth){
            $authors[]=[
                'author'=>author::query()->where('id','=',$auth['author_id'])->first(['id','AuthorNameA']),
                'Job'=>$auth['AuJob']
            ];       
        }
        $book1=book::query()->find($ID);
        if($book1['IsSeries']==1){
            return response()->json([
            'message'=>'The Details of this book:',
            'book'=>$book1,
            'author'=>$authors,
            'category' => $book->categorys->pluck('CatName','category_id'),
            'series' => series::query()->where('id','=',$book1['SeriesID'])->first('name')
        ]);
        }
        return response()->json([
            'message'=>'The Details of this book:',
            'book'=>$book1,
            'author'=>$authors,
            'category' => $book->categorys->pluck('CatName','category_id')
        ]);
    }

    public function showCategorys(){
        $categorys=category::orderBy('id','desc')->get(['id','CatNameA']);
        return response()->json([
            'message'=>'Our Categorys:',
            'data'=>$categorys
        ]);
    }

    public function showDetailsOfCategory($ID){
        $category=category::query()->find($ID);
        if($category==null){
            return response()->json([
                'message'=>'This category is not found..!',
                'data'=>0
            ],422);            
        }
        return response()->json([
            'message'=>'The Details of selected category:',
            'data'=>$category
        ]);
    }

    public function showBookByCategory($ID){
        $category=category::query()->find($ID);
        if($category==null){
            return response()->json([
                'message'=>'This category is not found..!',
                'data'=>0
            ],422);            
        }
        $books=$category->books;
        $ooks=[];
        foreach($books as $book){    
            $b=book::query()->where('id','=',$book['book_id'])->first(['id','BookNameA','BookPic']);
            //return $b;
            $author=$b->authors;
            $authors=[];
            if($author!=null){
                foreach($author as $auth){
                    $authors[]=author::query()->where('id','=',$auth['author_id'])->first(['id','AuthorNameA']);        
                }
            }
            $ooks[] =[ 
                    'id' => $b->id,
                    'name' => $b->BookNameA,
                    'image'=>$b->BookPic,
                    'author' => $authors
                ];
        }
        if($ooks==[]){
            return response()->json([
                'message'=>'This Categroy did not have books....',
                'data'=>0
            ]);
        }
        return response()->json([
            'message'=>'Books By selected Category;',
            'data'=>$ooks
        ]);
    }

    public function showAuthors(){
        $authors=author::orderBy('id','desc')->get(['id','Title','AuthorNameA']);
        return response()->json([
            'message'=>'Our Authors:',
            'data'=>$authors
        ]);
    }

    public function showAuthor($ID){
        $author=author::query()->find($ID);
        if($author==null){
            return response()->json([
                'message'=>'This author is not found..!',
                'data'=>0
            ],422);            
        }
        return response()->json([
            'message'=>'Details of selected Author:',
            'data'=>$author
        ]);
    }

    public function showBooksByAuthor($ID){
        $author=author::query()->find($ID);
        if($author==null){
            return response()->json([
                'message'=>'This author is not found..!',
                'data'=>0
            ],422);            
        }
        $books=$author->books;
        $BOOKS=[];
        foreach($books as $book){
            $BOOK=book::query()->find($book['book_id']);
            $BOOKS[]=[
                'id'=>$BOOK->id,
                'name'=>$BOOK->BookNameA,
                'image'=>$BOOK->BookPic,
                'category' => $BOOK->categorys->pluck('CatName','category_id'),
            ];
        }
        if($BOOKS==[]){
            return response()->json([
                'message'=>'Selected Author did not have Books....',
                'data'=>0
            ]);
        }
        return response()->json([
            'message'=>'Books of selected Author:',
            'data'=>$BOOKS
        ]);
    }

    public function showBorrowBooks(){
        $books=borrowBook::with('book')->orderBy('id','desc')->get();//return $books;
        foreach($books as $book){
            if($book['borrow_quantity']>=$book['total_quantity'])
                $status='unavaiable';
            else $status='avaiable';
            $authors=$book->book->authors;
            foreach($authors as $au){
                $author[]=author::query()->where('id','=',$au['author_id'])->first(['id','AuthorNameA']);
            }
            $BOOKS[]=[
                'id'=>$book->id,
                'book_id'=>$book->book_id,
                'book_name'=>$book->book['BookNameA'],
                'book_image'=>$book->book['BookPic'],
                'book_category'=>$book->book->categorys->pluck('CatName','category_id'),
                'book_author'=>$author,
                'status'=>$status
            ];
        }
        if($BOOKS==[]){
            return response()->json(['message'=>'We do not have books for borrowing..','data'=>0]);
        }
        return response()->json([
            'message'=>'Our Borrow Books:',
            'data'=>$BOOKS
        ]);
    }

    public function showBorrowBook($ID){
        $book=book::query()->find($ID);
        if($book==null){
            return response()->json([
                'message'=>'This book is not found..!',
                'data'=>0
            ],422);
        }
        $Bbook=borrowBook::where('book_id','=',$ID)->first();
        if($Bbook==null){
            return response()->json([
                'message'=>'This Book is not found n Borrowing Book....',
                'data'=>0
            ],422);
        }
        if($Bbook['borrow_quantity']>=$Bbook['total_quantity'])
            $status='unavaiable';
        else $status='avaiable';
        $author=$book->authors;
        $authors=[];
        foreach($author as $auth){
            $authors[]=[
                'author'=>author::query()->where('id','=',$auth['author_id'])->first(['id','AuthorNameA']),
                'Job'=>$auth['AuJob']
            ];       
        }
        $book1=book::query()->find($ID);
        if($book1['IsSeries']==1){
            return response()->json([
            'message'=>'The Details of this book:',
            'book'=>$book1,
            'author'=>$authors,
            'category' => $book->categorys->pluck('CatName','category_id'),
            'series' => series::query()->where('id','=',$book1['SeriesID'])->first('name'),
            'status'=>$status
        ]);
        }
        return response()->json([
            'message'=>'The Details of this book:',
            'book'=>$book1,
            'author'=>$authors,
            'category' => $book->categorys->pluck('CatName','category_id'),
            'status'=>$status
        ]);
    }

    public function showSeries(){
        $series=series::orderBy('id','desc')->get(['id','name']);
        return response()->json([
            'message'=>'Our Book Series:',
            'data'=>$series
        ]);
    }

    public function ShowSerie($ID){
        $series=series::query()->find($ID);
        if($series==null){
            return response()->json([
                'message'=>'This Series is Unfound..!',
                'data'=>0
            ],422);
        }
        $books=$series->books;
        //return $books;
        $ooks=[];
        foreach($books as $book){    
            $b=book::query()->where('id','=',$book['id'])->first(['id','BookNameA','BookPic']);
            //return $b;
            $author=$b->authors;
            $authors=[];
            if($author!=null){
                foreach($author as $auth){
                    $authors[]=author::query()->where('id','=',$auth['author_id'])->first(['id','AuthorNameA']);        
                }
            }
            $ooks[] =[ 
                    'id' => $b->id,
                    'name' => $b->BookNameA,
                    'image'=>$b->BookPic,
                    'author' => $authors,
                    'category'=>$b->categorys->pluck('CatName','category_id')
                ];
        }
        if($ooks==[]){
            return response()->json([
                'message'=>'This Series did not have books....',
                'data'=>0
            ]);
        }
        return response()->json([
            'message'=>'Books In This Series:',
            'data'=>$ooks
        ]);

    }

    public function AshowAuthors(){
        $authors=author::orderBy('id','desc')->paginate(10);
        return response()->json([
            'message'=>'Our Authors:',
            'data'=>$authors
        ]);
    }

    public function AshowBooks(){
        $perPage = request()->query('per_page', 10);
        $page = request()->query('page', 1);

        $allBooks = Book::with(['authors', 'categorys'])->orderBy('id','desc')->get();

        $books = $allBooks->map(function($allBook){
            $authors = $allBook->authors->map(function($auth){
                return author::query()
                    ->where('id', $auth['author_id'])
                    ->first(['id','AuthorNameA']);
            });

            return [
                'id' => $allBook->id,
                'name' => $allBook->BookNameA,
                'image' => $allBook->BookPic,
                'author' => $authors,
                'category' => $allBook->categorys->pluck('CatName','category_id'),
            ];
        });

        $currentPageItems = $books->slice(($page - 1) * $perPage, $perPage)->values();

        $paginatedBooks = new LengthAwarePaginator(
            $currentPageItems,
            $books->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return response()->json([
            'message' => 'Our Books:',
            'data' => $paginatedBooks
        ]);
    }

    public function AshowBorrowBooks(){
        $perPage =request()->query('per_page', 10);
        $page    =request()->query('page', 1);

        $paginator = borrowBook::with(['book.authors', 'book.categorys'])
            ->orderBy('id','desc')->paginate($perPage, ['*'], 'page', $page);

        $transformed = [];
        foreach ($paginator as $item) {
            $status = ($item->borrow_quantity >= $item->total_quantity) ? 'unavailable' : 'available';

            $authorIds = collect($item->book && $item->book->authors ? $item->book->authors : [])
                ->pluck('author_id')->filter()->unique()->values();

            $authors = $authorIds->isEmpty()
                ? collect()
                : author::whereIn('id', $authorIds)->get(['id','AuthorNameA']);

            $categories = ($item->book && $item->book->categorys)
                ? $item->book->categorys->pluck('CatName', 'category_id')
                : collect();

            $transformed[] = [
                'id'            => $item->id,
                'book_id'       => $item->book_id,
                'book_name'     => ($item->book ? $item->book->BookNameA : null),
                'book_image'    => ($item->book ? $item->book->BookPic : null),
                'book_category' => $categories,
                'book_author'   => $authors,
                'total_quantity'=> $item->total_quantity,
                'borrow_quantity'=>$item->borrow_quantity,
                'status'        => $status,
            ];
        }

        if ($paginator->total() === 0) {
            return response()->json([
                'message' => 'We do not have books for borrowing..',
                'data'    => 0,
            ]);
        }

        $payload = [
            'current_page'   => $paginator->currentPage(),
            'data'           => $transformed,
            'first_page_url' => $paginator->url(1),
            'from'           => $paginator->firstItem(),
            'last_page'      => $paginator->lastPage(),
            'last_page_url'  => $paginator->url($paginator->lastPage()),
            'next_page_url'  => $paginator->nextPageUrl(),
            'path'           => request()->url(),
            'per_page'       => $paginator->perPage(),
            'prev_page_url'  => $paginator->previousPageUrl(),
            'to'             => $paginator->lastItem(),
            'total'          => $paginator->total(),
        ];

        return response()->json([
            'message' => 'Our Borrow Books:',
            'data'    => $payload,
        ]);
    }

    public function AshowCategorys(){
        $categorys=category::orderBy('id','desc')->paginate(10);
        return response()->json([
            'message'=>'Our Categorys:',
            'data'=>$categorys
        ]);
    }

    public function AshowSeries(){
        $series=series::orderBy('id','desc')->paginate(10,['id','name']);
        return response()->json([
            'message'=>'Our Book Series:',
            'data'=>$series
        ]);
    }
}
