<x-app-layout>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
            <h1>Shopping Cart</h1>

            @if(count($items) > 0)
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('products.show', $item['product']) }}">
                                        {{ $item['product']->title }}
                                    </a>
                                </td>
                                <td>${{ number_format($item['product']->price, 2) }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>${{ number_format($item['subtotal'], 2) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.remove', $item['product']) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info">
                    Your cart is empty. <a href="{{ route('products.index') }}">Continue shopping</a>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            @if(count($items) > 0)
                <div class="card">
                    <div class="card-header">
                        <h5>Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                            <span>Shipping:</span>
                            <span>Free</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>${{ number_format($total, 2) }}</strong>
                        </div>

                        @auth
                            <form method="POST" action="{{ route('checkout') }}">
                                @csrf
                                <button type="submit" class="btn btn-success w-100 mb-2">Proceed to Checkout</button>
                            </form>
                            <form method="POST" action="{{ route('cart.clear') }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100">Clear Cart</button>
                            </form>
                        @else
                            <p class="text-muted"><a href="{{ route('login') }}">Log in</a> to checkout.</p>
                        @endauth
                    </div>
                </div>
            @endif
        </div>
    </div>
    </div>
</x-app-layout>
