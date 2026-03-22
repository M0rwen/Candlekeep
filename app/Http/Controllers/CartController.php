<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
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

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $product = Product::findOrFail($request->product_id);
        
        if ($product->stock < $request->quantity) {
            return back()->withErrors(['quantity' => 'Insufficient stock available.']);
        }

        $cart = Session::get('cart', []);
        $productId = $request->product_id;
        $quantity = $request->quantity;

        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
            
            // Check if total quantity exceeds stock
            if ($cart[$productId] > $product->stock) {
                return back()->withErrors(['quantity' => 'Insufficient stock available.']);
            }
        } else {
            $cart[$productId] = $quantity;
        }

        Session::put('cart', $cart);

        if ($request->has('redirect_to_cart')) {
            return redirect()->route('cart.index')->with('success', 'Product added to cart!');
        }

        return back()->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = Session::get('cart', []);
        $productId = $request->product_id;
        $quantity = $request->quantity;

        if ($quantity == 0) {
            unset($cart[$productId]);
        } else {
            if ($product->stock < $quantity) {
                return back()->withErrors(['quantity' => 'Insufficient stock available.']);
            }
            $cart[$productId] = $quantity;
        }

        Session::put('cart', $cart);

        return back()->with('success', 'Cart updated successfully!');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $cart = Session::get('cart', []);
        $productId = $request->product_id;

        unset($cart[$productId]);
        Session::put('cart', $cart);

        return back()->with('success', 'Product removed from cart!');
    }

    public function clear()
    {
        Session::forget('cart');
        return back()->with('success', 'Cart cleared!');
    }

    public function count()
    {
        $cart = Session::get('cart', []);
        return array_sum($cart);
    }
}
