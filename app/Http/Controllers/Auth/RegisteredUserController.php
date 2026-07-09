<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\Notification;
use App\Helpers\OtpHelper;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view("auth.register");
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            "name" => ["required", "string", "max:255"],
            "email" => [
                "required",
                "string",
                "lowercase",
                "email",
                "max:255",
                "unique:" . User::class,
            ],
            "role" => ["required", "in:buyer,seller"],
            "password" => ["required", "confirmed", Rules\Password::defaults()],
        ]);

        $user = User::create([
            "name" => $request->name,

            "email" => $request->email,

            "password" => Hash::make($request->password),

            "is_verified" => $request->role === "buyer",
        ]);

        $user->assignRole($request->role);

        if ($request->role === "seller") {
            $admins = User::role("admin")->get();

            foreach ($admins as $admin) {
                Notification::create([
                    "user_id" => $admin->id,

                    "title" => "Seller Verification Request",

                    "message" =>
                        $user->name .
                        " registered as a seller and needs verification.",

                    "is_read" => false,
                ]);
            }
        }
        OtpHelper::sendOtp($user);

        session([
            "pending_otp_email" => $user->email,
        ]);

        return redirect()
            ->route("otp.show")

            ->with(
                "success",

                "OTP has been sent to your email.",
            );
    }
}
