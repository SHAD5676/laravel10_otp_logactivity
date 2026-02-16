<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserOtp;
use Illuminate\Http\Request;
use Spatie\FlareClient\View;

class OtpController extends Controller
{

public function SmsSend($number, $otp){
      
    $curl = curl_init();


    

    $response = curl_exec($curl);
    unset($curl);
    }

    public function login()
    {
        return View('auth.otpLogin');
    }

    public function OTPinput(Request $request)
    {
        $user = User::where('mobile_no', $request->mobile)->first();

       // dd($user);

        /* Create a New OTP */

         $now = now();

         UserOtp::create([

            'user_id' => $user->id,
            'otp' => $otp,
            'expire_at' => $now->addMinutes(10)

        ]);


        $this->SmsSend($request->mobile, $otp);


        return View('auth.otpInput');
    }

    public function OTPVerity(Request $request){

    }





}


