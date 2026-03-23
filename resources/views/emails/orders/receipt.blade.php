<!DOCTYPE html>
<html>
<head>
    <title>Order Receipt</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee;">
        <h2 style="color: #6b0f1a;">Candlekeep Bookstore</h2>
        
        @if($emailType === 'completed')
            <p>Dear {{ $order->user->name }},</p>
            <p>Thank you for your purchase! Your order <strong>#{{ $order->order_number }}</strong> has been completely processed.</p>
        @else
            <p>Dear {{ $order->user->name }},</p>
            <p>There has been an update to your order <strong>#{{ $order->order_number }}</strong>.</p>
            <p>The status is now: <strong style="text-transform: uppercase;">{{ str_replace('_', ' ', $order->status) }}</strong></p>
        @endif

        <p>Please find attached the detailed PDF receipt for your records.</p>
        
        <p>If you have any questions, feel free to reply to this email.</p>
        
        <br>
        <p>Best regards,<br>The Candlekeep Team</p>
    </div>
</body>
</html>
