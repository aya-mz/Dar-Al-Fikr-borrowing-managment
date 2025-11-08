<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditProfileRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use App\Models\verifications;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function showProfile(){
        $id=Auth::user()->id;
        $user=User::query()->find($id);
        return response()->json([
            'message'=>'Your personal information :',
            'data'=>$user
        ]);
    }
    
    public function editData(EditProfileRequest $request){
        $id=Auth::user()->id;
        $user=User::query()->find($id);
        $verif=verifications::query()->where('email','=',$user['email'])->first();
        if($request['name']!=''){
            $user->name=$request['name'];
            $verif->name=$request['name'];
        }
        if($request['email']!=''){
            $user->email=$request['email'];
            $verif->email=$request['email'];
        }
        if($request['phone_Number']!=''){
            $user->phone_Number=$request['phone_Number'];
            $verif->phone_Number=$request['phone_Number'];
        }
        $user->save();
        $verif->save();
        return response()->json([
            'message'=>'Your Personal information has updated successfully... ',
            'data'=>$user
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request){
        $id=Auth::user()->id;
        $user=User::query()->find($id);
        $new_password=Hash::make($request['new_password']);
        $old_password=Hash::make($request['current_password']);
        if(!Hash::check($request->current_password,$user->password)){
            return response()->json([
                'data'=>[],
                'status'=>0,
                'message'=>'Current Password that you enter it is incorrect..!'
            ],500);
        }
        $user->password=$new_password;
        $user->save();
        return response()->json([
            'message'=>'Your password has reseted successfully.'
        ]);        
    }

    public function deleteAccount(){
        $id=Auth::user()->id;
        $user=User::query()->find($id);
        if($user==null){
            return response()->json([
                'message'=>'Your Acoount is not found...'
            ],422);
        }
        $verif=verifications::query()->where('email','=',$user['email'])->first();
        if($verif==null){
            return response()->json([
                'message'=>'Your Acoount is not found...'
            ],422);
        }
        $bb=$user->borrowingHistory;
        foreach($bb as $item){
            if($item['returned']==0)
                return response()->json([
                    'message'=>'You Borrowing Book ... Can not delete Your Account!',
                    'data'=>$item
                ]);
        }
        $verif->delete();
        $user->delete();
        $user1=User::query()->find($id);
        if($user1!=null){
            return response()->json([
                'message'=>'Your Acoount did not delete...'
            ],422);
        }
        return response()->json([
            'message'=>'Your Account has Deleted successfully.',
            'data'=>0
        ]);
    }
}
