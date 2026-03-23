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
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center bg-light">
                        <input type="checkbox" id="selectAll" class="form-check-input me-3" style="width: 1.2rem; height: 1.2rem; cursor: pointer;">
                        <h5 class="mb-0">Cart Items ({{ count($cartItems) }})</h5>
                    </div>
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            @php
                                $cover = $item['product']->photos->firstWhere('is_cover', true) ?? $item['product']->photos->first();
                            @endphp
                            <div class="row align-items-center mb-4 pb-4 border-bottom">
                                <div class="col-md-1 d-flex justify-content-center">
                                    <input type="checkbox" class="form-check-input item-select" 
                                           value="{{ $item['product']->id }}" 
                                           data-price="{{ $item['product']->price }}" 
                                           data-quantity="{{ $item['quantity'] }}"
                                           style="width: 1.2rem; height: 1.2rem; cursor: pointer;">
                                </div>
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
                                <div class="col-md-3">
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
                                                   class="form-control text-center" 
                                                   value="{{ $item['quantity'] }}" 
                                                   min="0" 
                                                   max="{{ $item['product']->stock }}">
                                            <button type="submit" class="btn btn-outline-secondary">Update</button>
                                        </div>
                                    </form>
                                    <small class="text-muted d-block mt-1">Stock: {{ $item['product']->stock }}</small>
                                </div>
                                <div class="col-md-2 text-end">
                                    <h6 class="fw-bold">₱{{ number_format($item['subtotal'], 2) }}</h6>
                                </div>
                                <div class="col-md-1 text-end">
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove Item">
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
                <div class="card position-sticky" style="top: 2rem;">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span id="summary-items-count">Subtotal (0 items)</span>
                            <span id="summary-subtotal">₱0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>Calculated at checkout</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="mb-0">Total</h5>
                            <h5 class="text-primary mb-0" id="summary-total">₱0.00</h5>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <form action="{{ route('checkout.prepare') }}" method="POST" id="checkout-form">
                                @csrf
                                <div id="checkout-hidden-inputs"></div>
                                <button type="submit" class="btn btn-primary w-100 py-2 fs-5" id="btn-checkout" disabled>
                                    <i class="fas fa-credit-card me-2"></i> Proceed to Checkout
                                </button>
                            </form>

                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mt-2">
                                <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                            </a>
                            
                            <form action="{{ route('cart.clear') }}" method="POST" class="mt-2 text-center">
                                @csrf
                                <button type="submit" class="btn btn-link text-danger text-decoration-none btn-sm">
                                    <i class="fas fa-trash me-1"></i> Clear Entire Cart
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.item-select');
    const summaryCount = document.getElementById('summary-items-count');
    const summarySubtotal = document.getElementById('summary-subtotal');
    const summaryTotal = document.getElementById('summary-total');
    const btnCheckout = document.getElementById('btn-checkout');
    const checkoutHiddenInputs = document.getElementById('checkout-hidden-inputs');

    function updateSummary() {
        let total = 0;
        let count = 0;
        checkoutHiddenInputs.innerHTML = '';

        itemCheckboxes.forEach(cb => {
            if (cb.checked) {
                const price = parseFloat(cb.dataset.price);
                const qty = parseInt(cb.dataset.quantity);
                total += (price * qty);
                count += qty;

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'selected_items[]';
                input.value = cb.value;
                checkoutHiddenInputs.appendChild(input);
            }
        });

        const formattedTotal = '₱' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        
        summaryCount.textContent = `Subtotal (${count} items)`;
        summarySubtotal.textContent = formattedTotal;
        summaryTotal.textContent = formattedTotal;

        if (count > 0) {
            btnCheckout.disabled = false;
        } else {
            btnCheckout.disabled = true;
        }

        // Sync selectAll checkbox state
        if (itemCheckboxes.length > 0) {
            selectAll.checked = Array.from(itemCheckboxes).every(cb => cb.checked);
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            itemCheckboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateSummary();
        });
    }

    itemCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSummary);
        // By default, let's select all items like Shopee does when entering the cart
        cb.checked = true;
    });

    // Initialize summary on first load
    if (itemCheckboxes.length > 0) {
        selectAll.checked = true;
        updateSummary();
    }
});
</script>
@endpush
