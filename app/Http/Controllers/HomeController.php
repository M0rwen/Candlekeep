<?php

namespace App\Http\Controllers;

use App\Models\Product;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;

class HomeController extends Controller
{
    /**
     * Display the bookstore homepage with featured products.
     */
    public function index(Request $request)
    {
        // 1. Initial query: If search term is provided, use Scout. Otherwise, use Eloquent.
        if ($request->filled('search')) {
            $query = Product::search($request->search);
            // In Scout, we must use Eloquent models to eagerly load relationships after fetching
            $isScout = true;
        } else {
            $query = Product::query()->where('status', 'active');
            $isScout = false;
        }

        // 2. Apply Filters (MP6)
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // 3. Execute and load relations
        if ($isScout) {
            // Scout pagination
            $products = $query->paginate(12);
            $products->load(['category', 'brand', 'photos']);
        } else {
            // Eloquent pagination
            $products = $query->with(['category', 'brand', 'photos'])
                ->orderByDesc('created_at')
                ->paginate(12);
        }

        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('home', compact('products', 'categories', 'brands'));
    }
}

