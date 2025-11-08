<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddEmailRequest;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\AdminPasswordRequest;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function login(AdminLoginRequest $request){
        $admin=Admin::query()->where('email','=',$request['email'])->first();
        if(!Hash::check($request->password, $admin->password)){
            return response()->json([
                'message'=>'Your password is incorrect..!',
                'data'=>0
            ],500);
        }
        $token=$admin->createToken("admin-token")->plainTextToken;
        $data=[];
        $data['admin']=$admin;
        $data['token']=$token;
        return response()->json([
            'message'=>'You has Logged in successfully..',
            'data'=>$data   
        ]);
    }

    public function logout(): JsonResponse
    {
        Auth::user()->currentAccessToken()->delete();
        return response()->json([
            'status'=>1,
            'data'=>[],
            'message'=>'logged out successfully'
        ]);
    }

    public function show(){
        $id=Auth::user()->id;
        if($id!=1){
            return response()->json([
                'message'=>'This operation is not avaliable for you..',
                'data'=>0
            ],422);
        }
        $admin=Admin::all();
        if($admin==null){
            return response()->json([
                'meesage'=>'unfound email..!',
                'data'=>0
            ],422);
        }
        return response()->json([
            'message'=>'Our Admin Accounts:',
            'data'=>$admin
        ]);
    }

    public function addEmail(AddEmailRequest $request){
        $AD=Auth::user()->id;
        if($AD==1){
            $admin=Admin::query()->create([
                'email'=>$request['email'],
                'password'=>$request['password']
            ]);
            return response()->json([
                'message'=>'This account has added successfully..',
                'data'=>$admin
            ]);
        }return response()->json([
            'message'=>'This operation unavailable for you..!',
            'data'=>0
        ],422);
    }

    public function deleteMe(){
        $id=Auth::user()->id;
        if($id!=1){
            $user=Admin::query()->find($id);
            $user->delete();
            return response()->json([
                'message'=>'Your account has deleted successfully...',
                'data'=>0
            ]);
        }
        return response()->json(['message'=>'sorry but your account unable deleted..!']);
    }

    public function deleteAcc($ID){
        //$request->validate(['id'=>'required|exists:admin,id']);
        $id=Auth::user()->id;
        if($id!=1){
            return response()->json([
                'message'=>'This operation unavailable for you..!',
                'data'=>0
            ],422);
        }
        if($ID==1){
            return response()->json([
                'message'=>'You can not delete your email..!',
                'data'=>0
            ],422);
        }
        $ad=Admin::query()->find($ID);
        if($ad==null){
            return response()->json([
                'message'=>'unfound id..!',
                'data'=>0
            ],422);
        }
        $ad->delete();
        return response()->json([
            'message'=>'This Email has deleted successfully.',
            'data'=>0
        ]);
    }

    public function resetPassword(AdminPasswordRequest $request){
        $id=Auth::user()->id;
        //return $id;
        $new_password=Hash::make($request['new_password']);
        $admin=Admin::query()->where('id','=',$id)->first();
        if(!Hash::check($request->current_password,$admin->password)){
            return response()->json([
                'message'=>'your password is incorrect..!',
                'data'=>0
            ],422);
        }
        $admin->password=$new_password;
        $admin->save();
        return response()->json([
            'message'=>'Your password has edited successfully..',
            'data'=>$admin
        ]);
    }

    public function showUsers(){
        $user=User::all();
        return response()->json([
            'message'=>'Our Users:',
            'data'=>$user
        ]);
    }
}
