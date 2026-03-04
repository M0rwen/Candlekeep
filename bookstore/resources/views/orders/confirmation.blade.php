<x-app-layout>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
            <div class="alert alert-success" role="alert">
                <h4 class="alert-heading">Order Confirmed!</h4>
                <p>Thank you for your purchase. Your order has been placed successfully.</p>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5>Order Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Order #:</strong> {{ $order->id }}</p>
                            <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i A') }}</p>
                            <p><strong>Status:</strong> <span class="badge bg-warning">{{ ucfirst($order->status) }}</span></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p><strong>Customer:</strong> {{ auth()->user()->name }}</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Order Items</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('products.show', $item->product) }}">
                                            {{ $item->product->title }}
                                        </a>
                                    </td>
                                    <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">${{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td class="text-end"><strong>${{ number_format($order->total, 2) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-primary">Continue Shopping</a>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">View My Orders</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>What's Next?</h5>
                </div>
                <div class="card-body">
                    <p>Your order has been placed and is being processed. A confirmation email has been sent to your registered email address.</p>
                    <p><strong>Next Steps:</strong></p>
                    <ul>
                        <li>Check your email for order confirmation</li>
                        <li>Digital products will be available for download immediately</li>
                        <li>You can leave reviews after receiving your order</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
