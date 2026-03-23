@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h1>Checkout</h1>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Shipping Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Shipping Address</label>
                            <textarea name="shipping_address" id="shipping_address" class="form-control" rows="3" required>{{ $user->address ?? '' }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="">Select Payment Method</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="paypal">PayPal</option>
                                <option value="cash_on_delivery">Cash on Delivery</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Order Notes (Optional)</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Any special instructions for your order..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check"></i> Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    @foreach($cartItems as $item)
                        @php
                            $cover = $item['product']->photos->firstWhere('is_cover', true) ?? $item['product']->photos->first();
                        @endphp
                        <div class="d-flex align-items-center mb-3">
                            @if ($cover)
                                <img src="{{ asset('storage/'.$cover->path) }}" 
                                     alt="{{ $item['product']->title }}" 
                                     class="me-3" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center me-3" 
                                     style="width: 50px; height: 50px;">
                                    <span class="small">📖</span>
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <h6 class="mb-1 small">{{ $item['product']->title }}</h6>
                                <p class="mb-0 small text-muted">Qty: {{ $item['quantity'] }} × ₱{{ number_format($item['product']->price, 2) }}</p>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0">₱{{ number_format($item['subtotal'], 2) }}</h6>
                            </div>
                        </div>
                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal ({{ count($cartItems) }} items)</span>
                        <span>₱{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h5>Total</h5>
                        <h5 class="text-primary">₱{{ number_format($total, 2) }}</h5>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h6 class="mb-3">Customer Information</h6>
                    <p class="mb-1"><strong>Name:</strong> {{ $user->name }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                    <p class="mb-0"><strong>Phone:</strong> {{ $user->phone ?? 'Not provided' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
