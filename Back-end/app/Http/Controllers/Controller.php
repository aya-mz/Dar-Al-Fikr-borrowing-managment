<?php

namespace App\Http\Controllers;

use App\Models\book;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    public function aa(){
        $missingImages = [];
$count=0;
        $books = book::all();

        foreach ($books as $book) {
            //return substr($book->BookPic,15,-4);
            if (!Storage::disk('public')->exists(substr($book->BookPic,15))) {
                $missingImages[] = [
                    'id' => $book->id,
                    'BookNameA' => $book->BookNameA,
                    'expected_path' =>  $book->BookPic,
                ];
                $count++;
            }
        }

        return response()->json(['count'=>$count,'data'=>$missingImages]);
    }
}
