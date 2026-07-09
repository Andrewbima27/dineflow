<?php

namespace App\Helpers;

use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;

class OtpHelper
{
    public static function generateOtp()
    {
        return rand(100000, 999999);
    }

    public static function sendOtp($user)
    {
        $otp = self::generateOtp();

        $user->update([
            "otp_code" => $otp,

            "otp_expires_at" => now()->addMinutes(10),

            "otp_last_sent_at" => now(),
        ]);

        Mail::to($user->email)->send(new OtpMail($user, $otp));
    }
}
