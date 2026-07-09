<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $users = User::count();

        $sellers = User::role("seller")->count();

        $buyers = User::role("buyer")->count();

        $products = Product::count();

        $orders = Order::count();

        $revenue = Order::where("status", "delivered")->sum("total_price");

        $recentOrders = Order::with("user")->latest()->take(5)->get();

        $recentUsers = User::latest()->take(5)->get();

        $topProducts = Product::withCount("orderItems")
            ->orderByDesc("order_items_count")
            ->take(5)
            ->get();

        $monthlyRevenue = Order::selectRaw(
            "
                    MONTH(created_at) as month,
                    SUM(total_price) as total
                ",
        )
            ->where("status", "delivered")
            ->whereYear("created_at", now()->year)
            ->groupBy(DB::raw("MONTH(created_at)"))
            ->orderBy("month")
            ->get();

        $months = [
            "Jan",
            "Feb",
            "Mar",
            "Apr",
            "May",
            "Jun",
            "Jul",
            "Aug",
            "Sep",
            "Oct",
            "Nov",
            "Dec",
        ];

        $revenueChart = [];

        for ($i = 1; $i <= 12; $i++) {
            $item = $monthlyRevenue->firstWhere("month", $i);

            $revenueChart[] = $item ? $item->total : 0;
        }

        return view(
            "admin.dashboard.index",

            compact(
                "users",
                "sellers",
                "buyers",
                "products",
                "orders",
                "revenue",
                "recentOrders",
                "recentUsers",
                "topProducts",
                "months",
                "revenueChart",
            ),
        );
    }
}
