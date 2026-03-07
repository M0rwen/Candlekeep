@extends('layouts.app')
@section('title', 'Order #'.$order->order_number.' - Candlekeep Bookstore')

@section('content')
<div class="container py-5">
    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
        <div>
            <h1 class="h3 mb-1 text-earth">Order #{{ $order->order_number }}</h1>
            <p class="text-muted mb-0">Placed on {{ $order->created_at->format('M d, Y') }} at {{ $order->created_at->format('h:i A') }}</p>
        </div>
        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary me-2">← Back to Orders</a>
            <a href="{{ route('orders.receipt', $order) }}" class="btn btn-maroon px-4">Download Receipt</a>
        </div>
    </div>

    <div class="row gx-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h4 class="h5 text-earth fw-bold mb-0">Items Purchased</h4>
                </div>
                <div class="card-body p-0 mt-3">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end pe-4">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td class="ps-4 py-3">
                                            @if($item->product)
                                                <a href="{{ route('products.show', $item->product) }}" class="text-decoration-none fw-semibold text-earth">
                                                    {{ $item->product->title }}
                                                </a>
                                            @else
                                                <span class="text-muted">Product Removed</span>
                                            @endif
                                        </td>
                                        <td class="text-center py-3 text-muted">₱{{ number_format($item->price, 2) }}</td>
                                        <td class="text-center py-3">{{ $item->quantity }}</td>
                                        <td class="text-end py-3 pe-4 fw-bold text-dark">₱{{ number_format($item->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            @if($order->notes)
                <div class="card shadow-sm border-0 bg-white">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                        <h4 class="h5 text-earth fw-bold mb-0">Order Notes</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="bg-light p-3 rounded rounded-3 text-muted" style="white-space: pre-wrap;">{{ $order->notes }}</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 bg-white mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h4 class="h5 text-earth fw-bold mb-0">Summary</h4>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-2 pb-2 text-muted border-bottom">
                        <span>Status</span>
                        @php
                            $badgeClass = match($order->status) {
                                'pending' => 'bg-warning text-dark',
                                'processing', 'shipped' => 'bg-info text-dark',
                                'delivered' => 'bg-success',
                                'cancelled' => 'bg-danger',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} px-2 py-1 text-uppercase">{{ $order->status }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 pb-2 text-muted border-bottom">
                        <span>Payment</span>
                        <span class="text-uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Subtotal</span>
                        <span>₱{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 text-muted">
                        <span>Shipping</span>
                        <span class="text-success">Free</span>
                    </div>
                    <div class="d-flex justify-content-between pt-3 border-top">
                        <span class="fs-5 fw-bold text-dark">Total</span>
                        <span class="fs-4 fw-bold text-earth">₱{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h4 class="h5 text-earth fw-bold mb-0">Shipping details</h4>
                </div>
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-1">{{ $order->user->name }}</h6>
                    <div class="text-muted small mb-3">{{ $order->user->email }}<br>{{ $order->user->phone ?? '' }}</div>
                    <div class="text-muted" style="white-space: pre-wrap;">{{ $order->shipping_address }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
