<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function salesData(Request $request)
    {
        // MP7: Sales bar chart with date range (date picker)
        // If range provided, use it. Otherwise, return yearly sales (grouped by month)
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        $query = Order::whereNotIn('status', ['cancelled']);

        if ($start && $end) {
            $query->whereBetween('created_at', [
                Carbon::parse($start)->startOfDay(), 
                Carbon::parse($end)->endOfDay()
            ]);
            
            // Group by day for specific range
            $sales = $query->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->mapWithKeys(function ($item) {
                return [Carbon::parse($item->date)->format('M d') => $item->total];
            });

        } else {
            // MP7: Charts yearly sales
            // Default: Current year, grouped by month
            $sales = $query->whereYear('created_at', Carbon::now()->year)
                ->select(
                    DB::raw('MONTH(created_at) as month'),
                    DB::raw('SUM(total_amount) as total')
                )
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [Carbon::create()->month($item->month)->format('M') => $item->total];
                });
                
            // Ensure all 12 months exist
            $allMonths = collect(range(1, 12))->mapWithKeys(function($m) {
                return [Carbon::create()->month($m)->format('M') => 0];
            });
            $sales = $allMonths->merge($sales);
        }

        return response()->json([
            'labels' => $sales->keys(),
            'data' => $sales->values(),
        ]);
    }

    public function productData()
    {
        // MP7: A pie chart showing the percentage of total sales contributed by each product.
        $productSales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereNotIn('orders.status', ['cancelled'])
            ->select(
                'products.title',
                DB::raw('SUM(order_items.subtotal) as total_sales')
            )
            ->groupBy('products.id', 'products.title')
            ->orderByDesc('total_sales')
            ->limit(10) // Top 10 products
            ->get();

        return response()->json([
            'labels' => $productSales->pluck('title'),
            'data' => $productSales->pluck('total_sales'),
        ]);
    }
}
