<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $sellerId = auth()->id();

        $products = Product::where("seller_id", $sellerId)->count();

        $orders = Order::whereHas("items.product", function ($query) use (
            $sellerId,
        ) {
            $query->where("seller_id", $sellerId);
        })->count();

        $revenue = Order::where("status", "delivered")
            ->whereHas("items.product", function ($query) use ($sellerId) {
                $query->where("seller_id", $sellerId);
            })
            ->sum("total_price");

        $pendingOrders = Order::where("status", "pending")
            ->whereHas("items.product", function ($query) use ($sellerId) {
                $query->where("seller_id", $sellerId);
            })
            ->count();

        $recentOrders = Order::whereHas("items.product", function ($query) use (
            $sellerId,
        ) {
            $query->where("seller_id", $sellerId);
        })
            ->latest()
            ->take(5)
            ->get();

        $monthlyRevenue = Order::where("status", "delivered")
            ->whereHas("items.product", function ($query) use ($sellerId) {
                $query->where("seller_id", $sellerId);
            })
            ->select(
                DB::raw("MONTH(created_at) as month"),
                DB::raw("SUM(total_price) as total"),
            )
            ->groupBy("month")
            ->pluck("total", "month");

        $chartData = [];

        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $monthlyRevenue[$i] ?? 0;
        }

        return view(
            "seller.dashboard.index",
            compact(
                "products",

                "orders",

                "revenue",

                "pendingOrders",

                "recentOrders",

                "chartData",
            ),
        );
    }
}
