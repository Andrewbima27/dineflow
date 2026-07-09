<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\SellerVerifiedMail;

class UserController extends Controller
{
    public function index()
    {
        $users = User::when(request("search"), function ($query) {
            $query
                ->where("name", "like", "%" . request("search") . "%")

                ->orWhere("email", "like", "%" . request("search") . "%");
        })

            ->latest()

            ->get();

        return view("admin.users.index", compact("users"));
    }

    public function suspend(User $user)
    {
        $user->update([
            "is_suspended" => true,
        ]);

        return back()->with("success", "User suspended successfully.");
    }

    public function unsuspend(User $user)
    {
        $user->update([
            "is_suspended" => false,
        ]);

        return back()->with("success", "User unsuspended successfully.");
    }

    public function verifySeller(User $user)
    {
        $user->update([
            "is_verified" => true,
        ]);

        \App\Models\Notification::where("title", "Seller Verification Request")
            ->where("message", "like", "%" . $user->name . "%")
            ->update([
                "is_read" => true,
            ]);

        \App\Models\Notification::create([
            "user_id" => $user->id,

            "title" => "Seller Account Verified",

            "message" =>
                "Your seller account has been verified. You can now access the seller dashboard.",

            "is_read" => false,
        ]);

        Mail::to($user->email)->send(new SellerVerifiedMail($user));

        return redirect()
            ->route("admin.users.index")
            ->with("success", "Seller verified successfully.");
    }
}
