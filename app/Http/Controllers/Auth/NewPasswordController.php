<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view("auth.reset-password-otp");
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            "email" => ["required", "email"],

            "otp" => ["required"],

            "password" => ["required", "confirmed", Rules\Password::defaults()],
        ]);

        $user = User::where("email", $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                "email" => "User not found.",
            ]);
        }

        /*
         |--------------------------------------------------------------------------
         | OTP Check
         |--------------------------------------------------------------------------
         */

        if ((string) $user->otp_code !== trim($request->otp)) {
            return back()->withErrors([
                "otp" => "Invalid OTP.",
            ]);
        }

        /*
         |--------------------------------------------------------------------------
         | OTP Expired
         |--------------------------------------------------------------------------
         */

        if (now()->gt($user->otp_expires_at)) {
            return back()->withErrors([
                "otp" => "OTP expired.",
            ]);
        }

        /*
         |--------------------------------------------------------------------------
         | Update Password
         |--------------------------------------------------------------------------
         */

        $user->update([
            "password" => Hash::make($request->password),

            "otp_code" => null,

            "otp_expires_at" => null,

            "otp_attempts" => 0,

            "otp_locked_until" => null,
        ]);

        return redirect()
            ->route("login")

            ->with(
                "success",

                "Password reset successfully.",
            );
    }
}
