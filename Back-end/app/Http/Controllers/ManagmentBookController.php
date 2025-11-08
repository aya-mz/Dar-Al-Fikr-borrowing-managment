<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddAuthorRequest;
use App\Http\Requests\AddBookRequest;
use App\Http\Requests\AddCategoryRequest;
use App\Http\Requests\EditBookRequest;
use App\Models\author;
use App\Models\book;
use App\Models\bookAuthor;
use App\Models\bookCategory;
use App\Models\borrowBook;
use App\Models\category;
use App\Models\series;
use Illuminate\Http\Request;

class ManagmentBookController extends Controller
{
    public function addBook(AddBookRequest $request){
        $re=[];
        if($request['IsSeries']==0)
            $request['SeriesID']=null;
        else $request->validate(['SeriesID'=>'required']); 
        $image=$request->file('BookPic');
        $book_image=time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('storage/'),$book_image);
        $book_image='public/storage/'.$book_image;
        $im['Image']="$book_image";
        $book=book::query()->create([
        'BookNameA'=>$request['BookNameA'],
        'Summary'=>$request['Summary'],
        'Note'=>$request['Note'],
        'IsSeries'=>$request['IsSeries'],
        'SeriesID'=>$request['SeriesID'],
        'BookLang'=>$request['BookLang'],
        'BookPic'=>$im['Image'],
        ]);
        $re[]=$book;
        foreach ($request->authors as $author) {
            $n=author::query()->find($author['id']);
            bookAuthor::query()->create([
                'book_id'=>$book['id'], 
                'author_id'=>$author['id'], 
                //'AuNDX'=>$author['ndx'], 
                'AuJob'=>$author['job']
            ]);
            $re[]=['author name'=>$n['AuthorNameA'],'author Job'=>$author['job']];
        }
        foreach($request->categories as $category){
            $cat=category::query()->find($category);
            bookCategory::query()->create([
                'book_id'=>$book['id'],
                'category_id'=>$category, 
                'MainCat'=>$cat['MainCat'], 
                'SubCat'=>$cat['SubCat'], 
                'CatName'=>$cat['CatNameA']
            ]);
            $re[]=['Category name'=>$cat['CatNameA']];
        }
        return $re;
    }
    
    public function deleteBook($ID){
        $book=book::query()->find($ID);
        if($book==null){
            return response()->json([
                'message'=>'This Book is unfound..!',
                'data'=>0
            ],422);
        }
        $book->delete();
        $book1=book::query()->find($ID);
        if($book1!=null){
            return response()->json([
                'message'=>'This Book UnDeleted..!',
                'data'=>$book1
            ],422);
        }
        return response()->json(['message'=>'This Book has deleted successfuly..','data'=>0]);
    }

    public function editBook(EditBookRequest $request,$ID){
        $book=book::query()->find($ID);
        if($book==null){
            return response()->json([
                'message'=>'This book is unfound..!',
                'data'=>0
            ],422);
        }
        $re=[];
        if($request['IsSeries']==0)
            $request['SeriesID']=null;
        else 
            $request->validate(['SeriesID'=>'required']);
        if($request['BookPic']!=null){
            $image=$request->file('BookPic');
            $book_image=time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('storage/'),$book_image);
            $book_image='public/storage/'.$book_image;
            $im['Image']="$book_image";
            $book->BookPic=$im['Image'];
        }
        if($request['BookNameA']!=null){
            $book->BookNameA=$request['BookNameA'];
        }
        if($request['Summary']!=null){
            $book->Summary=$request['Summary'];
        }
        if($request['Note']!=null){
            $book->Note=$request['Note'];
        }
        if($request['IsSeries']!=null){
            $book->IsSeries=$request['IsSeries'];
            $book->SeriesID=$request['SeriesID'];
        }
        if($request['BookLang']!=null){
            $book->BookLang=$request['BookLang'];
        }
        $book->save();
        $re[]=$book;
        if($request['authors']!=null){
            $book->authors()->delete();
            foreach ($request->authors as $author) {
                $n=author::query()->find($author['id']);
                bookAuthor::query()->create([
                    'book_id'=>$book['id'], 
                    'author_id'=>$author['id'], 
                    //'AuNDX'=>$author['ndx'], 
                    'AuJob'=>$author['job']
                ]);
                $re[]=['author name'=>$n['AuthorNameA'],'author Job'=>$author['job']];
            }
        }
        if($request['categories']!=null){
            $book->categorys()->delete();
            foreach($request->categories as $category){
                $cat=category::query()->find($category);
                bookCategory::query()->create([
                    'book_id'=>$book['id'],
                    'category_id'=>$category, 
                    'MainCat'=>$cat['MainCat'], 
                    'SubCat'=>$cat['SubCat'], 
                    'CatName'=>$cat['CatNameA']
                ]);
                $re[]=['Category name'=>$cat['CatNameA']];
            }
        }
        return response()->json([
            'message'=>'This book has updated successfully..',
            'data'=>$re
        ]);
    }

    public function addAuthor(AddAuthorRequest $request){
        $author=author::query()->create([
            'Title'=>$request['Title'],
            'AuthorNameA'=>$request['AuthorNameA'],
            'N_Alecso'=>$request['N_Alecso'], 
            'Descrip'=>$request['Descrip'], 
            'Birth'=>$request['Birth'], 
            'Gender'=>$request['Gender'], 
            'Nationality'=>$request['Nationality'], 
            'Note'=>$request['Note'],             
        ]);
        return response()->json([
            'message'=>'Your New Author has added successfully.',
            'data'=>$author
        ]);
    }
    
    public function deleteAuthor($ID){
        $author=author::query()->find($ID);
        if($author==null){
            return response()->json([
                'message'=>'This Author is unfound..!',
                'data'=>0
            ],422);
        }
        $books=$author->books;
        foreach($books as $book){
            $aB=bookAuthor::query()->where('book_id','=',$book['book_id'])->get();
            $count=count($aB);
            //return $count;
            if($count==1){
                $b=book::query()->find($book['book_id']);
                $b->delete();
            }
        }
        $author->delete();
        $author1=author::query()->find($ID);
        if($author1!=null){
            return response()->json([
                'message'=>'This Author unDeleted..!',
                'data'=>$author1
            ],422);
        }
        return response()->json(['message'=>'This Author has Deleted successfully..','data'=>0]);
    }

    public function editAuthor(Request $request,$ID){
        $author=author::query()->find($ID);
        if($author==null){
            return response()->json([
                'message'=>'This author is unfound..!',
                'data'=>0
            ],422);
        }
        $request->validate([
        'AuthorNameA'=>'unique:authors,AuthorNameA|string',
        'Birth'=>'int', 
        'Gender'=>'in:ذكر,أنثى', 
        ]);
        if($request['Title']!=null){
            $author->Title=$request['Title'];
        }
        if($request['AuthorNameA']!=null){
            $author->AuthorNameA=$request['AuthorNameA'];
        }
        if($request['N_Alecso']!=null){
            $author->N_Alecso=$request['N_Alecso'];
        }
        if($request['Descrip']!=null){
            $author->Descrip=$request['Descrip'];
        }
        if($request['Birth']!=null){
            $author->Birth=$request['Birth'];
        }
        if($request['Gender']!=null){
            $author->Gender=$request['Gender'];
        }
        if($request['Nationality']!=null){
            $author->Nationality=$request['Nationality'];
        }
        if($request['Note']!=null){
            $author->Note=$request['Note'];
        }
        $author->save();
        return response()->json([
            'message'=>'This author has updated successfully..',
            'data'=>$author
        ]);        
    }

    public function addCategory(AddCategoryRequest $request){
        if($request['MainCat']==$request['SubCat']){
            $main=1;
        }
        else
             $main=0;
        $ca=$request['MainCat']+100;
        if($request['MainCat']>$request['SubCat']||$request['SubCat']>$ca){
            return response()->json([
                'message'=>'You Subnet Category is not matched with Main Category..',
                'data'=>0
            ],422);
        }
        $category=category::query()->create([
            'CatNameA'=>$request['CatNameA'], 
            'MainCat'=>$request['MainCat'], 
            'SubCat'=>$request['SubCat'], 
            'main'=>$main, 
            'KeyWord'=>$request['KeyWord'], 
        ]);
        return response()->json([
            'message'=>'Your New Category has added successfully.',
            'data'=>$category
        ]);       
    }

    public function deleteCategory($ID){
        $category=category::query()->find($ID);
        if($category==null){
            return response()->json([
                'message'=>'This Category is unfound..!',
                'data'=>0
            ],422);
        }
        $books=$category->books;
        foreach($books as $book){
            $aB=bookCategory::query()->where('book_id','=',$book['book_id'])->get();
            $count=count($aB);
            //return $count;
            if($count==1){
                $b=book::query()->find($book['book_id']);
                $b->delete();
            }
        }
        $category->delete();
        $category1=category::query()->find($ID);
        if($category1!=null){
            return response()->json([
                'message'=>'This Category is unDeleted..!',
                'data'=>$category1
            ],422);
        }
        return response()->json([
            'message'=>'This Category has deleted successfully..',
            'data'=>0
        ]);
    }

    public function editCategory(Request $request,$ID){
        $category=category::query()->find($ID);
        if($category==null){
            return response()->json([
                'message'=>'This Category is unfound..',
                'data'=>0
            ],422);
        }
        $request->validate([
        'CatNameA'=>'unique:categorys,CatNameA', 
        'SubCat'=>'unique:categorys,SubCat',
        ]);
        if($request['CatNameA']!=null){
            $category->CatNameA=$request['CatNameA'];
        }
        if($request['MainCat']!=null){
            $category->MainCat=$request['MainCat'];
        }
        if($request['SubCat']!=null){
            $category->SubCat=$request['SubCat'];
            if($category['MainCat']==$request['SubCat'])
                $category->main=1;
        }
        if($request['KeyWord']!=null){
            $category->KeyWord=$request['KeyWord'];
        }
        $category->save();
        return response()->json([
            'message'=>'This Category has updated successfully..',
            'data'=>$category
        ]);
    }

    public function addSeries(Request $request){
        $request->validate(['name'=>'required|unique:series,name|string|max:255']);
        $series=series::query()->create(['name'=>$request['name']]);
        return response()->json([
            'message'=>'You new series has added successfully..',
            'data'=>$series
        ]); 
    }

    public function deleteSeries($ID){
        $series=series::query()->find($ID);
        if($series==null){
            return response()->json([
                'message'=>'This series is unfound..!',
                'data'=>0
            ],422);
        }
        $series->delete();
        $series1=series::query()->find($ID);
       if($series1!=null){
            return response()->json([
                'message'=>'This Series is unDeleted..!',
                'data'=>$series1
            ],422);
        }
        return response()->json([
            'message'=>'This Series has deleted successfully..',
            'data'=>0
        ]);        
    }

    public function editSeries(Request $request,$ID){
        $series=series::query()->find($ID);
        if($series==null){
            return response()->json([
                'message'=>'This Series is unfound..!',
                'data'=>0
            ],422); 
        }
        $request->validate(['name'=>'unique:series,name|string']);
        if($request['name']!=null){
            $series->name=$request['name'];
        }
        $series->save();
        return response()->json([
            'message'=>'This Series has updated successfully..',
            'data'=>$series
        ]);
    }

    public function addBorrow(Request $request){
        $request->validate(['book_id'=>'required|exists:books,id|unique:borrow_books,book_id','total_quantity'=>'required|int|max:10']);
        $bbook=borrowBook::query()->create([
            'book_id'=>$request['book_id'],
            'total_quantity'=>$request['total_quantity']
        ]);
        return response()->json([
            'message'=>'This book has added to borrowing list successfully..',
            'data'=>$bbook
        ]);
    }

    public function deleteBorrow($ID){
        $bbook=borrowBook::query()->find($ID);
        if($bbook==null){
            return response()->json([
                'message'=>'This Borrow Book is unfound..!',
                'data'=>0
            ],422); 
        }
        if($bbook['borrow_quantity']!=0){
            return response()->json([
                'message'=>'We can not delete it,This Borrow Book have borrowing books..!',
                'advance'=>'You must have all Borrowing books in library to delete it.',
                'data'=>$bbook
            ],422);
        }
        $bbook->delete();
        $bbook1=borrowBook::query()->find($ID);
        if($bbook1!=null){
            return response()->json([
                'message'=>'This Borrow Book has not deleted..',
                'data'=>$bbook1
            ],422);
        }
        return response()->json([
            'message'=>'This Borrow Book has deleted successfully..',
            'data'=>0
        ]);
    }

    public function editBorrow(Request $request,$ID){
        $bbook=borrowBook::query()->find($ID);
        if($bbook==null){
            return response()->json([
                'message'=>'This Borrow Book is unfound..!',
                'data'=>0
            ],422);
        }
        $request->validate(['total_quantity'=>'required|int|max:10']);
        if($bbook['borrow_quantity']>$request['total_quantity']){
            return response()->json([
                'message'=>'You can not edite it, you have borrowing books greater than your edit..!',
                'data'=>$bbook
            ],422);
        }
        $bbook->total_quantity=$request['total_quantity'];
        $bbook->save();
        return response()->json([
            'message'=>'Book quantity has updated successfully..',
            'data'=>$bbook
        ]);
    }
}
