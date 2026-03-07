<!DOCTYPE html>
<html>
<head>
    <title>Order Status Update</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f8f9fa; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: white; padding: 30px; border: 1px solid #ddd; }
        .status-update { background: #e7f3ff; padding: 15px; margin: 20px 0; border-radius: 5px; border-left: 4px solid #007bff; }
        .order-info { background: #f8f9fa; padding: 15px; margin: 20px 0; border-radius: 5px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; border-radius: 0 0 8px 8px; border: 1px solid #ddd; border-top: none; }
        .btn { display: inline-block; padding: 12px 24px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Order Status Update</h1>
            <p>Your order status has changed</p>
        </div>

        <div class="content">
            <h2>Order #{{ $order->order_number }}</h2>
            <p>Dear {{ $order->user->name }},</p>
            <p>We're writing to inform you that your order status has been updated.</p>

            <div class="status-update">
                <h3>Status Change</h3>
                <p><strong>Previous Status:</strong> {{ ucfirst($oldStatus) }}</p>
                <p><strong>New Status:</strong> {{ ucfirst($order->status) }}</p>
                <p><strong>Updated:</strong> {{ $order->updated_at->format('M d, Y H:i') }}</p>
            </div>

            <div class="order-info">
                <h3>Order Summary</h3>
                <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>
                <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                <p><strong>Items:</strong> {{ $order->items->count() }} product(s)</p>
            </div>

            @if($order->status === 'shipped')
                <div class="status-update">
                    <h3>Shipping Information</h3>
                    <p>Your order has been shipped! You should receive it soon based on your selected shipping method.</p>
                    <p><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
                </div>
            @elseif($order->status === 'delivered')
                <div class="status-update">
                    <h3>Delivery Confirmation</h3>
                    <p>Your order has been successfully delivered! We hope you enjoy your purchase.</p>
                    <p>If you have any issues with your order, please contact us immediately.</p>
                </div>
            @elseif($order->status === 'cancelled')
                <div class="status-update" style="background: #ffe7e7; border-left-color: #dc3545;">
                    <h3>Order Cancellation</h3>
                    <p>Your order has been cancelled. If you have already made a payment, a refund will be processed according to our refund policy.</p>
                    <p>Please contact us if you have any questions about this cancellation.</p>
                </div>
            @endif

            <p>You can view your complete order details and download your receipt from your account dashboard.</p>
        </div>

        <div class="footer">
            <p>If you have any questions about your order, please don't hesitate to contact us.</p>
            <p>Thank you for shopping with us!</p>
        </div>
    </div>
</body>
</html>
