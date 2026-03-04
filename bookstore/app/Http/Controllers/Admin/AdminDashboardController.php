<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total');

        $currentYear = now()->year;
        $monthly = Order::selectRaw('MONTH(created_at) as month, SUM(total) as total')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month');

        $monthlyLabels = range(1, 12);
        $monthlyValues = array_map(
            fn ($m) => (float) ($monthly[$m] ?? 0),
            $monthlyLabels
        );

        $yearly = Order::selectRaw('YEAR(created_at) as year, SUM(total) as total')
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        $yearlyLabels = $yearly->pluck('year');
        $yearlyValues = $yearly->pluck('total')->map(fn ($v) => (float) $v);

        $productSales = OrderItem::selectRaw('product_id, SUM(quantity * unit_price) as revenue')
            ->groupBy('product_id')
            ->with('product')
            ->get();

        $productLabels = $productSales->map(fn ($row) => optional($row->product)->title ?? 'Unknown');
        $productValues = $productSales->pluck('revenue')->map(fn ($v) => (float) $v);

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'monthlyLabels',
            'monthlyValues',
            'yearlyLabels',
            'yearlyValues',
            'productLabels',
            'productValues',
            'recentOrders'
        ));
    }
}

