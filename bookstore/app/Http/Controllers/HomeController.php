<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()) {
            return redirect()->route('dashboard');
        }

        $featuredProducts = Product::with('category', 'images')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::orderBy('name')->get();

        $latestReviews = Review::with('user', 'product')
            ->latest()
            ->take(6)
            ->get();

        return view('home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'latestReviews' => $latestReviews,
        ]);
    }
}

