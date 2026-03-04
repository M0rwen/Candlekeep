<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdateMail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Order::with('user');

            return DataTables::eloquent($query)
                ->addColumn('customer', fn (Order $order) => $order->user->name ?? '—')
                ->addColumn('actions', function (Order $order) {
                    return view('admin.orders.partials.actions', compact('order'))->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.orders.index');
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,completed,cancelled'],
        ]);

        $order->status = $data['status'];
        $order->save();

        Mail::to($order->user->email)->send(new OrderStatusUpdateMail($order));

        return redirect()->back()->with('success', 'Order status updated.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->back()->with('success', 'Order deleted.');
    }
}

