@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-5">
    <h1>Shopping Cart</h1>

    @if(empty($cartItems))
        <div class="text-center py-5">
            <div class="mb-4">
                <span class="display-1">🛒</span>
            </div>
            <h3>Your cart is empty</h3>
            <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Continue Shopping</a>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Cart Items ({{ count($cartItems) }})</h5>
                    </div>
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            @php
                                $cover = $item['product']->photos->firstWhere('is_cover', true) ?? $item['product']->photos->first();
                            @endphp
                            <div class="row align-items-center mb-4 pb-4 border-bottom">
                                <div class="col-md-2">
                                    @if ($cover)
                                        <img src="{{ asset('storage/'.$cover->path) }}" 
                                             alt="{{ $item['product']->title }}" 
                                             class="img-fluid rounded">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 80px;">
                                            <span class="display-6">📖</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <h6 class="mb-1">{{ $item['product']->title }}</h6>
                                    <p class="text-muted small mb-0">{{ optional($item['product']->category)->name ?? 'Uncategorized' }}</p>
                                    <p class="fw-bold text-primary mb-0">₱{{ number_format($item['product']->price, 2) }}</p>
                                </div>
                                <div class="col-md-3">
                                    <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                        <div class="input-group input-group-sm" style="max-width: 120px;">
                                            <input type="number" name="quantity" 
                                                   class="form-control" 
                                                   value="{{ $item['quantity'] }}" 
                                                   min="0" 
                                                   max="{{ $item['product']->stock }}">
                                            <button type="submit" class="btn btn-outline-secondary">Update</button>
                                        </div>
                                    </form>
                                    <small class="text-muted">Stock: {{ $item['product']->stock }}</small>
                                </div>
                                <div class="col-md-2 text-end">
                                    <h6 class="fw-bold">₱{{ number_format($item['subtotal'], 2) }}</h6>
                                </div>
                                <div class="col-md-1 text-end">
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal ({{ count($cartItems) }} items)</span>
                            <span>₱{{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <h5>Total</h5>
                            <h5 class="text-primary">₱{{ number_format($total, 2) }}</h5>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary">
                                <i class="fas fa-credit-card"></i> Proceed to Checkout
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                            <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i> Clear Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
