<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $data = [];

        if ($user->roles()->where('name', 'admin')->exists()) {
            // Admin stats
            $data['isAdmin'] = true;
            $data['totalUsers'] = User::count();
            $data['totalProducts'] = Product::count();
            $data['totalOrders'] = Order::count();
            $data['totalRevenue'] = Order::sum('total');
            $data['recentOrders'] = Order::with('user')->latest()->take(5)->get();

            // Monthly sales for current year
            $currentYear = now()->year;
            $monthly = Order::selectRaw('MONTH(created_at) as month, SUM(total) as total')
                ->whereYear('created_at', $currentYear)
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->pluck('total', 'month');

            $data['monthlySalesLabels'] = range(1, 12);
            $data['monthlySalesValues'] = array_map(
                fn ($m) => (float) ($monthly[$m] ?? 0),
                $data['monthlySalesLabels']
            );

            // Yearly sales (last 5 years)
            $yearly = Order::selectRaw('YEAR(created_at) as year, SUM(total) as total')
                ->groupBy('year')
                ->orderBy('year')
                ->get();

            $data['yearlySalesLabels'] = $yearly->pluck('year');
            $data['yearlySalesValues'] = $yearly->pluck('total')->map(fn ($v) => (float) $v);
        } else {
            // Customer stats
            $data['isAdmin'] = false;
            $data['myOrders'] = Order::where('user_id', $user->id)->count();
            $data['myRecentOrders'] = Order::where('user_id', $user->id)
                ->with('items.product')
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard', $data);
    }
}

