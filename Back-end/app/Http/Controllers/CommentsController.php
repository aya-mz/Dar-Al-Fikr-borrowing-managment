<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentsRequest;
use App\Http\Requests\EditCommentsRequest;
use App\Models\book;
use App\Models\comments;
use App\Models\User;
use Dom\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentsController extends Controller
{
    public function postComment($ID,CommentsRequest $request){
        $id=Auth::user()->id;
        $book=book::query()->find($ID);
        if($book==null){
            return response()->json([
                'message'=>'This Book is unfound',
                'data'=>0
            ],422);
        }
        $comment=comments::query()->create([
            'user_id'=>$id,
            'book_id'=>$ID,
            'comment'=>$request['comment'],
            'comment_time'=>date_create('now')
        ]);
        return response()->json([
            'message'=>'You have successfully commented on this book.',
            'data'=>$comment
        ]);
    }

    public function showComments($ID){
        $book=book::query()->find($ID);
        if($book==null){
            return response()->json([
                'message'=>'This Book is unfound',
                'data'=>0
            ],422);
        }
        $comment=$book->comments;
        $comments=[];
        foreach($comment as $c){
            $name=User::query()->where('id','=',$c['user_id'])->first('name');
            $comments[]=[
                'id'=>$c['id'],
                'user_id'=>$c['user_id'],
                'user_name'=>$name['name'],
                'comment'=>$c['comment'],
                'time_comment'=>$c['comment_time']
            ];
        }
        if($comments==[]){
            return response()->json([
                'message'=>'This Book does not have comments....',
                'data'=>0
            ]);
        }
        return response()->json([
            'message'=>'Comments of This Book:',
            'data'=>$comments
        ]);        
    }

    public function deleteComment($book_id,$comment_id){
        $id=Auth::user()->id;
        $book=book::query()->find($book_id);
        if($book==null){
            return response()->json([
                'message'=>'This book is not found..!',
                'data'=>$comment_id
            ],422);            
        }
        $comment=comments::query()->find($comment_id);
        if($comment==null){
            return response()->json([
                'message'=>'This comment is not found..!',
                'data'=>$comment_id
            ],422);
        }
        if($book_id!=$comment['book_id']){
            return response()->json([
                'message'=>'This Comment is not for this book..!',
                'data'=>0
            ],422);
        }
        if($id!=$comment['user_id']){
            return response()->json([
                'message'=>'This Comment is not for you..!',
                'data'=>0
            ],422);
        }
        $comment->delete();
        $comment1=comments::query()->find($comment_id);
        if($comment1!=null){
            return response()->json([
                'message'=>'This commnet not deleted.!',
                'data'=>$comment1
            ],422);
        }
        return response()->json([
            'message'=>'Your comment Has deleted successfuly..',
            'data'=>0
        ]);
    }

    public function editComment($book_id,$comment_id,EditCommentsRequest $request){
        $id=Auth::user()->id;
        $book=book::query()->find($book_id);
        if($book==null){
            return response()->json([
                'message'=>'This book is not found..!',
                'data'=>$comment_id
            ],422);            
        }
        $comment=comments::query()->find($comment_id);
        if($comment==null){
            return response()->json([
                'message'=>'This comment is not found..!',
                'data'=>$comment_id
            ],422);
        }
        if($book_id!=$comment['book_id']){
            return response()->json([
                'message'=>'This Comment is not for this book..!',
                'data'=>0
            ],422);
        }
        if($id!=$comment['user_id']){
            return response()->json([
                'message'=>'This Comment is not for you..!',
                'data'=>0
            ],422);
        }
        $comment->comment=$request['comment'];
        $comment->save();
        return response()->json([
            'message'=>'Your Edited comment:',
            'data'=>$comment
        ]);
    }
}
