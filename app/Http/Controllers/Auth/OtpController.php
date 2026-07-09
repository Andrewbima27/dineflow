<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\OtpHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    public function show()
    {
        return view("auth.verify-otp");
    }

    public function verify(Request $request)
    {
        $request->validate([
            "email" => "required|email",

            "otp" => "required",
        ]);

        $user = User::where("email", $request->email)->first();

        /*
        |--------------------------------------------------------------------------
        | OTP Locked Check
        |--------------------------------------------------------------------------
        */

        if (
            $user &&
            $user->otp_locked_until &&
            now()->lt($user->otp_locked_until)
        ) {
            return back()->withErrors([
                "otp" => "Too many failed attempts. Try again later.",
            ]);
        }

        if (!$user) {
            return back()->withErrors([
                "email" => "User not found.",
            ]);
        }

        if ((string) $user->otp_code !== trim($request->otp)) {
            $attempts = $user->otp_attempts + 1;

            /*
            |--------------------------------------------------------------------------
            | Lock After 5 Attempts
            |--------------------------------------------------------------------------
            */

            if ($attempts >= 5) {
                $user->update([
                    "otp_attempts" => 0,

                    "otp_locked_until" => now()->addMinutes(10),
                ]);

                return back()->withErrors([
                    "otp" =>
                        "Too many failed attempts. OTP locked for 10 minutes.",
                ]);
            }

            $user->update([
                "otp_attempts" => $attempts,
            ]);

            return back()->withErrors([
                "otp" => "Invalid OTP.",
            ]);
        }

        if (now()->gt($user->otp_expires_at)) {
            return back()->withErrors([
                "otp" => "OTP expired.",
            ]);
        }

        $user->update([
            "otp_code" => null,

            "otp_expires_at" => null,

            "otp_attempts" => 0,

            "otp_locked_until" => null,

            "last_login_at" => now(),
        ]);

        Auth::login($user);

        if ($user->hasRole("admin")) {
            return redirect()->route("admin.dashboard");
        }

        if ($user->hasRole("seller")) {
            if (!$user->is_verified) {
                auth()->logout();

                return redirect()
                    ->route("login")
                    ->withErrors([
                        "email" => "Seller account is waiting admin approval.",
                    ]);
            }

            return redirect()->route("seller.dashboard");
        }

        return redirect()->route("home");
    }

    public function resend(Request $request)
    {
        $user = User::where("email", $request->email)->first();

        if (!$user) {
            return back();
        }

        /*
        |--------------------------------------------------------------------------
        | Resend Cooldown
        |--------------------------------------------------------------------------
        */

        if (
            $user->otp_last_sent_at &&
            now()->diffInSeconds($user->otp_last_sent_at) < 60
        ) {
            return back()->withErrors([
                "otp" => "Please wait before requesting another OTP.",
            ]);
        }

        OtpHelper::sendOtp($user);

        return back()->with(
            "success",

            "OTP resent successfully.",
        );
    }
}
