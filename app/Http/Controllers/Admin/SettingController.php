<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        if (!$setting) {
            $setting = Setting::create([]);
        }

        return view("admin.settings.index", compact("setting"));
    }

    public function update(Request $request)
    {
        $request->validate([
            "marketplace_name" => "required",

            "support_email" => "required|email",

            "delivery_fee" => "required|numeric",
        ]);

        $setting = Setting::first();

        $setting->update(
            $request->only([
                "marketplace_name",
                "support_email",
                "delivery_fee",
            ]),
        );

        return back()->with("success", "Settings updated successfully.");
    }
}
