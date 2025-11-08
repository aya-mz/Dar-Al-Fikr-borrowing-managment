<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgetPasswordRequest;
use App\Http\Requests\ForgetPasswordVerificationRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ReloginRequest;
use App\Http\Requests\ReregisterRequest;
use App\Http\Requests\VerifiLoginRequest;
use App\Http\Requests\VerifiRegisterRequest;
use App\Models\User;
use App\Models\verifications;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function sendRegisterVerification(RegisterRequest $request){
        $code=rand(1000,9999);
        $email=$request['email'];
        $ver=verifications::query()->where('email','=',$request['email'])->orwhere('phone_Number','=',$request['phone_Number'])->get();
        if($ver!=null){
            foreach($ver as $v)
            $v->delete();
        }
        Mail::raw("Your verification code is: $code", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Email Verification Code');
        });
        $verif=verifications::query()->create([
            'email'=>$request['email'],
            'name'=>$request['name'],
            'phone_Number'=>$request['phone_Number'],
            'yearBirth'=>$request['yearBirth'],
            'password'=>$request['password'],
            'code'=>$code
        ]);
        return response()->json([
            'message' => 'Verification code sent.',
            'data'=>$verif
        ]);
    }

    public function register(VerifiRegisterRequest $request){
        $verifi=verifications::query()->find($request['id']);
        $user=User::query()->where('email','=',$verifi['email'])
                            ->orWhere('phone_Number','=',$verifi['phone_Number'])
                            ->first();
        if($user!=null){
            return response()->json([
               'message'=>'The email or phone number has already been taken.' 
            ],422);
        }
        if($verifi['code']==$request['code']){
            $user=User::query()->create([
                'name'=>$verifi['name'],
                'email'=>$verifi['email'],
                'phone_Number'=>$verifi['phone_Number'],
                'password'=>$verifi['password']
            ]);
            $token=$user->createToken("API TOKEN")->plainTextToken;
            $data=[];
            $data['user']=$user;
            $data['token']=$token;
            return response()->json([
                'status'=>1,
                'data'=>$data,
                'message'=>'User registered successfully'
            ]);
        }
        return response()->json(['This Code is not correct.!'],500);
    }

    public function resendRegister(ReregisterRequest $request){
        $code=rand(1000,9999);
        $user=verifications::query()->find($request['id']);
        $user->code=$code;
        $user->save();
        $email=$user['email'];
        Mail::raw("Your verification code is: $code", function ($message) use ($email) {
            $message->to($email)
                    ->subject('New Email Verification Code');
        });
        return response()->json([
            'message' => 'Verification code sent.',
            'data'=>$user
        ]);
    }
    
    public function loginVerification(LoginRequest $request){
        if(is_numeric($request['phone_Number_or_email'])==1){
            $request->validate([
                'phone_Number_or_email'=>['digits:10','exists:users,phone_Number']
            ],[
                'phone_Number_or_email.exists'=>'The selected phone  number is invalid.'
            ]);
            $phone_Number=$request['phone_Number_or_email'];
            //return $phone_Number; 
            if(!Auth::attempt(['phone_Number' => $phone_Number, 'password' => $request['password']])){
                $message='Phone number and password does not match with our record.';
            return response()->json([
                 'data'=>[],
                 'status'=>0,
                 'message'=>$message
                ],500);
            }
            $user=User::query()->where('phone_Number','=',$request['phone_Number_or_email'])->first();
            $code=rand(1000,9999);
            $verif=verifications::query()->where('phone_Number','=',$request['phone_Number_or_email'])->first();
            $verif->code=$code;
            $verif->save();
            $email=$user['email'];
            Mail::raw("Your verification code is: $code", function ($message) use ($email) {
                $message->to($email)
                        ->subject('Email Verification Code');
            });
            return response()->json([
                'message' => 'Verification code sent.',
                'data'=>$user,
                'code'=>$code
            ]);
        }
        else{
            $email=$request['phone_Number_or_email'];
            $request->validate([
                'phone_Number_or_email'=>['exists:users,email']
            ],[
                'phone_Number_or_email.exists'=>'The selected email is invalid.'
            ]);
            if(!Auth::attempt(['email' => $email, 'password' => $request['password']])){
                $message='Email and password does not match with our record.';
            return response()->json([
                'data'=>[],
                'status'=>0,
                'message'=>$message
               ],500);
            }
            $user=User::query()->where('email','=',$request['phone_Number_or_email'])->first();
                        $code=rand(1000,9999);
            $verif=verifications::query()->where('email','=',$request['phone_Number_or_email'])->first();
            $verif->code=$code;
            $verif->save();
            $email=$user['email'];
            Mail::raw("Your verification code is: $code", function ($message) use ($email) {
                $message->to($email)
                        ->subject('Email Verification Code');
            });
            return response()->json([
                'message' => 'Verification code sent.',
                'data'=>$user,
                'code'=>$code
            ]);
        }
    }

    public function reLoginVerification(Request $request){
        $request->validate([
            'id'=>['required','exists:users,id']
        ]);
        $user=User::query()->find($request['id']);
        $code=rand(1000,9999);
        $verif=verifications::query()->where('email','=',$user['email'])->first();
        $verif->code=$code;
        $verif->save();
        $email=$user['email'];
        Mail::raw("Your verification code is: $code", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Email Verification Code');
        });
        return response()->json([
            'message' => 'Verification code sent.',
            'data'=>$user,
            'code'=>$code
        ]);
    }

    public function forgetPasswordVerification(ForgetPasswordVerificationRequest $request){
        $user=User::query()->where('email','=',$request['email'])->first();
        if($user['phone_Number']!=$request['phone_Number'] || $user['name']!=$request['name']){
            return response()->json([
                'data'=>[],
                'status'=>0,
                'message'=>'Your data is not correct..!'
            ],500);
        }
        $code=rand(1000,9999);
        $verif=verifications::query()->where('email','=',$request['email'])->first();
        $verif->code=$code;
        $verif->save();
        $email=$user['email'];
        Mail::raw("Your verification code is: $code", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Verification Code For Forget Password ');
        });
        return response()->json([
            'message' => 'Verification code sent.',
            'data'=>$user,
            'code'=>$code
        ]);
    }

    public function reForgetPasswordVerification(Request $request){
        $request->validate([
            'id'=>['required','exists:users,id']
        ]);
        $user=User::query()->find($request['id']);
        $code=rand(1000,9999);
        $verif=verifications::query()->where('email','=',$user['email'])->first();
        $verif->code=$code;
        $verif->save();
        $email=$user['email'];
        Mail::raw("Your verification code is: $code", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Verification Code For Forget Password ');
        });
        return response()->json([
            'message' => 'Verification code sent.',
            'data'=>$user,
            'code'=>$code
        ]);
    }

    public function forgetPassword(ForgetPasswordRequest $request){
        $user=User::query()->find($request['id']);
        $verif=verifications::query()->where('email','=',$user['email'])->first();
        if($verif['code']!=$request['code']){
            return response()->json([
                'data'=>[],
                'status'=>0,
                'message'=>'Your Verification code is not correct..!'
            ],500);
        }
        $pass=Str::random(8);
        $password=Hash::make($pass);
        $user->password=$pass;
        $user->save();
        return response()->json([
            'message'=>'Your New Password is:',
            'data'=>[$pass]
        ]);        
    }

    public function login(VerifiLoginRequest $request){
            $user=User::query()->find($request['id']);
            $verif=verifications::query()->where('phone_Number','=',$user['phone_Number'])->first();
            if($verif['code']!=$request['code']){
                return response()->json(['This Code is not correct.!'],500);
            }
            $token=$user->createToken("API TOKEN")->plainTextToken;
            $data=[];
            $data['user']=$user;
            $data['token']=$token;
            return response()->json([
                'status'=>1,
                'data'=>$data,
                'message'=>'User logged in successfully'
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
}
