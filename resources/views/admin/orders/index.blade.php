@extends('admin.layouts.app')

@section('title', 'Orders - Candlekeep Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-earth">Orders</h1>
    <div class="d-flex gap-2">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Search orders..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-earth btn-sm">Search</button>
        </form>
        @if(request('search'))
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="text-decoration-none">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $order->user->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $order->user->email }}</small>
                                </div>
                            </td>
                            <td class="fw-bold">₱{{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                                        <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                        <option value="processing" @selected($order->status === 'processing')>Processing</option>
                                        <option value="shipped" @selected($order->status === 'shipped')>Shipped</option>
                                        <option value="delivered" @selected($order->status === 'delivered')>Delivered</option>
                                        <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm d-flex gap-1" role="group">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-earth rounded">View</a>
                                    <a href="{{ route('orders.receipt', $order) }}" class="btn btn-outline-earth rounded">Receipt</a>
                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('WARNING: Are you sure you want to delete this order entirely?');" class="m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded h-100">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                @if(request('search'))
                                    No orders found matching your search.
                                @else
                                    No orders found.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($orders->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                </div>
                <div>{{ $orders->links('pagination::bootstrap-5') }}</div>
            </div>
        @endif
    </div>
</div>
@endsection
