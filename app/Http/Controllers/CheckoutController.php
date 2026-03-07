<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product && $product->status === 'active' && $product->stock >= $quantity) {
                $subtotal = $product->price * $quantity;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];
                $total += $subtotal;
            }
        }

        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Your cart contains invalid items.');
        }

        $user = Auth::user();
        
        return view('checkout.index', compact('cartItems', 'total', 'user'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'in:credit_card,paypal,cash_on_delivery'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Your cart is empty.']);
        }

        $user = Auth::user();
        $totalAmount = 0;
        $orderItems = [];

        // Validate stock and calculate total
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            
            if (!$product || $product->status !== 'active') {
                return back()->withErrors(['cart' => 'Some products in your cart are no longer available.']);
            }

            if ($product->stock < $quantity) {
                return back()->withErrors(['cart' => "Insufficient stock for product: {$product->title}"]);
            }

            $subtotal = $product->price * $quantity;
            $totalAmount += $subtotal;

            $orderItems[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
                'subtotal' => $subtotal,
            ];
        }

        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => Order::generateOrderNumber(),
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'shipping_address' => $request->shipping_address,
            'notes' => $request->notes,
        ]);

        // Create order items and update stock
        foreach ($orderItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],
            ]);

            // Update product stock
            $product = Product::find($item['product_id']);
            $product->stock -= $item['quantity'];
            $product->save();
        }

        // Clear cart
        Session::forget('cart');

        // Send confirmation email (this will be handled by the OrderController)
        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed successfully! Check your email for confirmation.');
    }
}
