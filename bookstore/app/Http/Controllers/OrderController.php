<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function confirmation(Order $order)
    {
        // Check if this order belongs to the user
        if ($order->user_id !== auth()->id() && !auth()->user()->roles()->where('name', 'admin')->exists()) {
            abort(403, 'Unauthorized');
        }

        return view('orders.confirmation', compact('order'));
    }

    public function index()
    {
        // Show user's orders
        $orders = auth()->user()->orders()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Check authorization
        if ($order->user_id !== auth()->id() && !auth()->user()->roles()->where('name', 'admin')->exists()) {
            abort(403, 'Unauthorized');
        }

        return view('orders.show', compact('order'));
    }
}
