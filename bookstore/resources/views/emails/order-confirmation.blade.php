@component('mail::message')
# Order Confirmation

Thank you for your purchase! Your order has been confirmed.

**Order Details**

Order Number: **#{{ $order->id }}**  
Order Date: **{{ $order->created_at->format('M d, Y H:i A') }}**  
Status: **{{ ucfirst($order->status) }}**

---

## Order Items

@foreach($order->items as $item)
- **{{ $item->product->title }}**
  - Price: ${{ number_format($item->unit_price, 2) }}
  - Quantity: {{ $item->quantity }}
  - Subtotal: ${{ number_format($item->unit_price * $item->quantity, 2) }}

@endforeach

---

**Order Total: ${{ number_format($order->total, 2) }}**

---

@if($order->items->where('product.digital_file_path', '!=', null)->count() > 0)
**Digital Products**

Your digital products are ready for download. Please log in to your account to access them.
@endif

@component('mail::button', ['url' => route('orders.show', $order)])
View Order Details
@endcomponent

If you have any questions about your order, please don't hesitate to contact us.

Thanks,  
{{ config('app.name') }}
@endcomponent
