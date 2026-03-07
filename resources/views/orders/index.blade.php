@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-5">
    <h1>My Orders</h1>

    @if($orders->isEmpty())
        <div class="text-center py-5">
            <div class="mb-4">
                <span class="display-1">📦</span>
            </div>
            <h3>No orders yet</h3>
            <p class="text-muted">You haven't placed any orders yet. Start shopping to see your orders here.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Start Shopping</a>
        </div>
    @else
        <div class="row">
            @foreach($orders as $order)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">Order #{{ $order->order_number }}</h5>
                                <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
                            </div>
                            <div>
                                <span class="badge 
                                    {{ $order->status === 'delivered' ? 'bg-success' : 
                                       ($order->status === 'shipped' ? 'bg-info' :
                                       ($order->status === 'processing' ? 'bg-warning' :
                                       ($order->status === 'cancelled' ? 'bg-danger' : 'bg-secondary'))) }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6>Order Items</h6>
                                    @foreach($order->items as $item)
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="me-2">{{ $item->quantity }}x</span>
                                            <span class="flex-grow-1">{{ $item->product->title }}</span>
                                            <span class="fw-bold">₱{{ number_format($item->subtotal, 2) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-md-4 text-end">
                                    <h6>Total: ₱{{ number_format($order->total_amount, 2) }}</h6>
                                    <small class="text-muted">{{ $order->payment_method }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Shipping to: {{ $order->shipping_address }}</small>
                                <div>
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-primary btn-sm">View Details</a>
                                    <a href="{{ route('orders.receipt', $order) }}" class="btn btn-outline-secondary btn-sm">Download Receipt</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
