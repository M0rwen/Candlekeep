<x-app-layout>
    <div class="container mt-4">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary mb-3">← Back to Orders</a>

        <div class="row">
            <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Order #{{ $order->id }}</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i A') }}</p>
                            <p><strong>Status:</strong> <span class="badge bg-{{ $order->status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($order->status) }}</span></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p><strong>Customer:</strong> {{ $order->user->name }}</p>
                            <p><strong>Email:</strong> {{ $order->user->email }}</p>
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
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Order Summary</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Order ID:</strong> {{ $order->id }}</p>
                    <p class="mb-2"><strong>Placed:</strong> {{ $order->created_at->diffForHumans() }}</p>
                    <p class="mb-3"><strong>Total Amount:</strong> ${{ number_format($order->total, 2) }}</p>
                    
                    <p class="text-muted">
                        @if($order->status === 'pending')
                            Your order is being processed.
                        @elseif($order->status === 'completed')
                            Your order has been completed. Thank you for your purchase!
                        @else
                            {{ ucfirst($order->status) }}
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
