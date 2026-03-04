<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(12);
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'digital_file' => 'nullable|file',
            'photos.*' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('digital_file')) {
            $data['digital_file_path'] = $request->file('digital_file')->store('digital', 'public');
        }

        $product = Product::create($data);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('products', 'public');
                ProductImage::create(['product_id' => $product->id, 'path' => $path]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load('images', 'category');
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'digital_file' => 'nullable|file',
            'photos.*' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('digital_file')) {
            // delete old if exists
            if ($product->digital_file_path) {
                Storage::disk('public')->delete($product->digital_file_path);
            }
            $data['digital_file_path'] = $request->file('digital_file')->store('digital', 'public');
        }

        $product->update($data);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('products', 'public');
                ProductImage::create(['product_id' => $product->id, 'path' => $path]);
            }
        }

        return redirect()->route('products.show', $product)->with('success', 'Product updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // delete images
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->path);
            $img->delete();
        }
        if ($product->digital_file_path) {
            Storage::disk('public')->delete($product->digital_file_path);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted');
    }

    /**
     * Remove a product image.
     */
    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return redirect()->route('products.edit', $product)->with('success', 'Image removed');
    }
}
