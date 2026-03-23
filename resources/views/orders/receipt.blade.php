<!DOCTYPE html>
<html>
<head>
    <title>Order Receipt - {{ $order->order_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
        .company-name { font-size: 24px; font-weight: bold; margin-bottom: 5px; }
        .receipt-title { font-size: 18px; color: #666; }
        .order-info { margin-bottom: 30px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .info-section { background: #f9f9f9; padding: 15px; border-radius: 5px; }
        .info-title { font-weight: bold; margin-bottom: 10px; color: #333; }
        .info-item { margin-bottom: 5px; font-size: 14px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th, .items-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .items-table th { background: #f5f5f5; font-weight: bold; }
        .total-row { font-weight: bold; background: #f5f5f5; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">Your Store</div>
        <div class="receipt-title">Order Receipt</div>
        <div>Order #{{ $order->order_number }}</div>
        <div>{{ $order->created_at->format('M d, Y H:i') }}</div>
    </div>

    <div class="order-info">
        <div class="info-grid">
            <div class="info-section">
                <div class="info-title">Customer Information</div>
                <div class="info-item"><strong>Name:</strong> {{ $order->user->name }}</div>
                <div class="info-item"><strong>Email:</strong> {{ $order->user->email }}</div>
                <div class="info-item"><strong>Shipping Address:</strong></div>
                <div class="info-item">{{ $order->shipping_address }}</div>
            </div>
            
            <div class="info-section">
                <div class="info-title">Order Information</div>
                <div class="info-item"><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y') }}</div>
                <div class="info-item"><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</div>
                <div class="info-item"><strong>Status:</strong> {{ ucfirst($order->status) }}</div>
            </div>
        </div>
    </div>

    <div class="items-section">
        <h3>Order Items</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->title }}</td>
                        <td style="text-align: right;">PHP {{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td style="text-align: right;">PHP {{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                    <td><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    @if($order->notes)
        <div class="notes-section">
            <h3>Order Notes</h3>
            <p>{{ $order->notes }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Thank you for your order!</p>
        <p>This is a computer-generated receipt and does not require a signature.</p>
    </div>
</body>
</html>
