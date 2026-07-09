<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where("status", "delivered")->sum("total_price");

        $totalOrders = Order::count();

        $completedOrders = Order::where("status", "delivered")->count();

        $pendingOrders = Order::where("status", "pending")->count();

        $recentTransactions = Order::with("user")->latest()->take(10)->get();

        $topProducts = Product::withCount("orderItems")
            ->orderByDesc("order_items_count")
            ->take(5)
            ->get();

        return view(
            "admin.reports.index",

            compact(
                "totalRevenue",
                "totalOrders",
                "completedOrders",
                "pendingOrders",
                "recentTransactions",
                "topProducts",
            ),
        );
    }

    public function exportPdf()
    {
        $totalRevenue = \App\Models\Order::where("status", "delivered")->sum(
            "total_price",
        );

        $completedOrders = \App\Models\Order::where(
            "status",
            "delivered",
        )->count();

        $pendingOrders = \App\Models\Order::where("status", "pending")->count();

        $recentOrders = \App\Models\Order::with(["user", "payment"])
            ->latest()
            ->take(10)
            ->get();

        $pdf = Pdf::loadView(
            "admin.reports.pdf",

            compact(
                "totalRevenue",
                "completedOrders",
                "pendingOrders",
                "recentOrders",
            ),
        );

        return $pdf->download("dineflow-report.pdf");
    }
}
