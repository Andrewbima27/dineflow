<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\OtpHelper;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view("auth.forgot-password");
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            "email" => ["required", "email"],
        ]);

        $user = User::where("email", $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                "email" => "No account found with this email.",
            ]);
        }

        OtpHelper::sendOtp($user);

        session([
            "pending_otp_email" => $user->email,
        ]);

        return redirect("/reset-password-otp");
    }
}
