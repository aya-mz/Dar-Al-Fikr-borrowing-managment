<?php

namespace App\Http\Controllers;

use App\Http\Requests\BorrowBookRequest;
use App\Models\book;
use App\Models\borrowBook;
use App\Models\borrowingHistory;
use App\Models\card;
use App\Models\User;
use App\Notifications\BorBook;
use App\Notifications\Day4Book;
use App\Notifications\Day4Card;
use App\Notifications\RetBook;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class CardController extends Controller
{
    public function addCard(Request $request){
        if(is_numeric($request['user'])){
            $request->validate(['user'=>'required|digits:10|exists:users,phone_Number']);
            $user=User::query()->where('phone_Number','=',$request['user'])->first();
        }
        else{
            $request->validate(['user'=>'required|exists:users,email']);
            $user=User::query()->where('email','=',$request['user'])->first();
        }
        $card=card::query()->where('user_id','=',$user['id'])->where('status','=','active')->first();
        if($card!=null){
            return response()->json([
                'message'=>'This email already have an active card..!',
                'data'=>$card
            ],422);
        }
        //return date('Y-m-d',strtotime('+1 year',strtotime(date('Y-m-d'))));
        $card=card::query()->create([
            'user_id'=>$user['id'],
            'start_date'=>date('Y-m-d'),
            'end_date'=>date('Y-m-d',strtotime('+1 year',strtotime(date('Y-m-d')))),
            'status'=>'active'
        ]);
        return response()->json([
            'message'=>'You added a card successfully..',
            'data'=>$card
        ]);
    }

    public function showCards(){
        $cards=card::select('id','user_id','status')
                ->orderByDesc('start_date')   // الأحدث أولاً (أكبر id)
                ->get();
        foreach($cards as $card){
            $user=User::query()->find($card['user_id']);
            $card['email']=$user['email'];
            $card['phone_Number']=$user['phone_Number'];
        }
        return response()->json([
            'message'=>'Our Borrowing Cards:',
            'data'=>$cards
        ]);
    }

    public function showcard($ID){
        $card=card::query()->find($ID);
        if($card==null){
            return response()->json([
                'message'=>'Unfound ID',
                'data'=>0
            ],422);
        }
        $card->user;
        return response()->json([
            'message'=>'Details of selected card:',
            'data'=>$card,
        ]);

    }

    public function showMyCard(){
        $id=Auth::user()->id;
        $user=User::query()->find($id);
        $cards=$user->card;
        //return $cards;
        if($cards=='[]'){
            return response()->json([
                'message'=>'You do not have any borrowing cards yat..!',
                'data'=>0
            ]);
        }
        return response()->json([
            'message'=>'Your Borrowing cards:',
            'data'=>$cards
        ]);
    }

    public function editStatus(){
        $cards=card::all();
        foreach($cards as $card){
            if ($card['end_date']<date('Y-m-d')){
                $card->status='unactive';
                $card->save();
            }
            if($card['end_date']>date('Y-m-d')){
                $card->status='active';
                $card->save();                
            }
        }
    }

    public function borrowBook(BorrowBookRequest $request){
        if(is_numeric($request['user'])){
            $request->validate(['user'=>'required|digits:10|exists:users,phone_Number']);
            $user=User::query()->where('phone_Number','=',$request['user'])->first();
        }
        else{
            $request->validate(['user'=>'required|exists:users,email']);
            $user=User::query()->where('email','=',$request['user'])->first();
        }
        $cards=$user->card;
        $card_id=0;
        foreach($cards as $card){
            if($card['status']=='active')
                $card_id=$card['id'];
        }
        if($card_id==0){
            return response()->json([
                'message'=>'This card is unactive..!',
                'data'=>0
            ],422);
        }
        $card=card::query()->find($card_id);
        $bHistory=$card->borrowingHistory;
        //return $bHistory;
        foreach($bHistory as $bb){
            if($bb['returned']!=1)
                return response()->json([
                    'message'=>'This card has a book unreturned yat..!',
                    'data'=>$bb
                ],422);
        }
        $borBook=borrowBook::query()->where('book_id','=',$request['book_id'])->first();
        if($borBook['total_quantity']==$borBook['borrow_quantity']){
            return response()->json([
                'message'=>'This Book is Unavaliable..',
                'data'=>0
            ],422);
        }
        $new=$borBook['borrow_quantity']+1;
        $borBook->borrow_quantity=$new;
        $borBook->save();
        $borrowing=borrowingHistory::query()->create([
            'user_id'=>$card['user_id'],
            'card_id'=>$card['id'],
            'book_id'=>$request['book_id'],
            'borrowing_date'=>date('Y-m-d'),
            'returned'=>0,
            'return_date'=>null
        ]);
        $book=book::query()->find($request['book_id']);
        Notification::send($user,new BorBook($book['BookNameA'],date('Y-m-d')));
        return response()->json([
            'message'=>'This Book has borrowing successfully..',
            'data'=>$borrowing
        ]);        
    }

    public function ShowHistory(){
        $id=Auth::user()->id;
        $user=User::query()->find($id);
        $history=$user->borrowingHistory;
        if($history=='[]'){
            return response()->json([
                'message'=>'You do not have any borrowing yat..',
                'data'=>0
            ]);
        }
        foreach($history as $his){
            $book=book::query()->find($his['book_id']);
            $his['book_name']=$book['BookNameA'];
            $his['book_image']=$book['BookPic'];
        }
        return response()->json([
            'message'=>'Your Borrowing history:',
            'data'=>$history
        ]);
    }

    public function showBorrowingBook(){
        $borrow=borrowingHistory::query()->where('returned','=',0)->orderBy('id','desc')->get();
        if($borrow=='[]'){
            return response()->json([
                'message'=>'We do not have any book in borrowing..',
                'data'=>0
            ]);
        }
        $history=[];
        $historying=[];
        foreach($borrow as $borr){
            $history['id']=$borr['id'];
            $history['borrowing_date']=$borr['borrowing_date'];
            $user=User::query()->find($borr['user_id']);
            $book=book::query()->find($borr['book_id']);
            $history['book_id']=$borr['book_id'];
            $history['book_name']=$book['BookNameA'];
            $history['book_image']=$book['BookPic'];
            $history['card_id']=$borr['card_id'];
            $history['user_id']=$borr['user_id'];
            $history['email']=$user['email'];
            $history['phone_Number']=$user['phone_Number'];
            $historying[]=$history;
        }
        return response()->json([
            'message'=>'Our Books that still borrowing:',
            'data'=>$historying
        ]);
    }

    public function returnBook($ID){
        $card=borrowingHistory::query()->find($ID);
        if($card==null){
            return response()->json([
                'message'=>'This id is unfound..',
                'data'=>0
            ],422);
        }
        if($card['returned']==1){
            return response()->json([
                'message'=>'This book is already returned..'
            ]);
        }
        $book=borrowBook::query()->where('book_id','=',$card['book_id'])->first();
        $book->borrow_quantity=$book['borrow_quantity']-1;
        $book->save();
        $card->return_date=date('Y-m-d');
        $card->returned=1;
        $card->save();
        $BA=book::query()->find($card['book_id']);
        $user=User::query()->find($card['user_id']);
        Notification::send($user,new RetBook($BA['BookNameA'],date('Y-m-d')));
        return response()->json([
            'message'=>'This book has returned successfully..',
            'data'=>$card
        ]);
    }

    public function checkreturnedbook(){
        $history=borrowingHistory::query()->where('returned','=',0)->get();
        foreach($history as $item){
            // return $item->borrowing_date;
            $dd=Carbon::parse($item->borrowing_date)->copy()->addDays(14);
            if($dd<=date('Y-m-d')){
                // return "aaaa";
                $user=User::query()->find($item['user_id']);
                $b=borrowingHistory::query()->find($item['id']);
                $book=book::query()->find($b['book_id']);
                $name=  (string) $book['BookNameA'];
                // $da=$item['borrowing_date'];
                // return $da;
                Notification::send($user,new Day4Book($name,$b['borrowing_date'],$user['id']));
            }
        }
    }

    public function checkactiveCard(){
        $card=card::query()->where('status','=','active')->get();
        foreach($card as $item){
            $dd=Carbon::parse($item->end_date)->copy()->subDay()->format('Y-m-d');
            //return $dd;
            if($dd==date('Y-m-d')){
                $user=User::query()->find($item['user_id']);
                $car=card::query()->find($item['id']);
                Notification::send($user,new Day4Card($user['id'],$car['id'],$car['end_date']));
            }
        }
    }

        public function unreadNotification(){
        $unread=Auth::User()->unreadNotifications;
        $unread_cout=Auth::User()->unreadNotifications->count();
        $notification=[];
        foreach($unread as $i){
            $now=Carbon::now();
            $i->read_at=$now;
            $i->update();
            $notification[]=$i['data'];
        }
        if($notification==[]){
            return response()->json([
                'message'=>'you do not have any unread notification to show it',
                'data'=>0
            ],422);
        }
        return response()->json([
            'message'=>'Your Unread Notifications:',
            'data'=>[$unread_cout,$notification]
        ]);
    }
    public function Notification(){
        $id=Auth::user()->id;
        $user=User::query()->find($id);
        $notification=[];
        foreach ($user->notifications as $i) {
            if($i['read_at']!=null)
            $notification[]=$i['data'];        
        }
        if($notification==[]){
            return response()->json([
                'message'=>'you do not have any notification to show it',
                'data'=>0
            ],422);
        }
        return response()->json([
            'message'=>'Your Notifications:',
            'data'=>[$notification]
        ]);
    }
}
