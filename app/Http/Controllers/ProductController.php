<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'brand', 'photos'])
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        if ($product->status !== 'active') {
            abort(404);
        }

        $product->load(['category', 'brand', 'photos', 'reviews.user']);
        
        $relatedProducts = Product::with(['photos'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $products = Product::with(['category', 'brand', 'photos'])
            ->where('status', 'active')
            ->where(function($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            })
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('products.search', compact('products', 'query'));
    }
}
