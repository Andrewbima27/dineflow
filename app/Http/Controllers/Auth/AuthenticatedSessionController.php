<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Helpers\OtpHelper;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view("auth.login");
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Suspended Check
        |--------------------------------------------------------------------------
        */

        if ($user->is_suspended) {
            auth()->logout();

            return back()->withErrors([
                "email" => "Your account has been suspended.",
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Seller Approval Check
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole("seller") && !$user->is_verified) {
            auth()->logout();

            return back()->withErrors([
                "email" =>
                    "Your seller account is waiting for admin verification.",
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Demo Account (Skip OTP)
        |--------------------------------------------------------------------------
        */

        $demoAccounts = [
            "admin.demo@dineflow.my.id",
            "seller.demo@dineflow.my.id",
            "buyer.demo@dineflow.my.id",
        ];

        if (in_array($user->email, $demoAccounts)) {
            if ($user->hasRole("admin")) {
                return redirect()->route("admin.dashboard");
            }

            if ($user->hasRole("seller")) {
                return redirect()->route("seller.dashboard");
            }

            return redirect()->route("home");
        }

        /*
        |--------------------------------------------------------------------------
        | OTP Required
        |--------------------------------------------------------------------------
        */

        OtpHelper::sendOtp($user);

        auth()->logout();

        session([
            "pending_otp_email" => $user->email,
        ]);

        return redirect()
            ->route("otp.show")
            ->with("success", "OTP has been sent to your email.");
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard("web")->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect("/");
    }
}
