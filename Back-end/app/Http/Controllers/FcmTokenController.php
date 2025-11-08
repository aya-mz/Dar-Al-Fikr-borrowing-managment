<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\TestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FcmTokenController extends Controller
{
    public function updateFcm(Request $request)
    {

        $id = Auth::user()->id; // المستخدم الحالي (لازم يكون مسجل دخول)

        $user=User::query()->find($id);
        $user->update([
            'fcm_token' => $request->fcm_token,
        ]);

        return response()->json(['message' => 'FCM token saved successfully']);
    }

    public function sendToUser(){
        $id=Auth::user()->id;
        $user = User::query()->find($id);

        $user->notify(new TestNotification());

        return response()->json(['message' => 'Notification sent to user ID: '.$id]);
    }

    public function me(Request $request){
        $request->validate([
            'fcm_token' => 'required|string',
        ]);
        $this->updateFcm($request);
        $this->sendToUser();
    }
}
