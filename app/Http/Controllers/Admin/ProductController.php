<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductImport;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'brand'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'status' => ['required', 'in:active,archived'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
            'photos.*' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['slug'] = Str::slug($data['title']).'-'.Str::random(6);

        $product = Product::create($data);

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('products', 'public');

            ProductPhoto::create([
                'product_id' => $product->id,
                'path' => $path,
                'is_cover' => true,
            ]);
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('products', 'public');

                ProductPhoto::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'is_cover' => false,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $product->load('photos');

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'status' => ['required', 'in:active,archived'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
            'photos.*' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($data['title'] !== $product->title) {
            $data['slug'] = Str::slug($data['title']).'-'.Str::random(6);
        }

        $product->update($data);

        if ($request->hasFile('cover_image')) {
            $product->photos()->where('is_cover', true)->delete();

            $path = $request->file('cover_image')->store('products', 'public');

            ProductPhoto::create([
                'product_id' => $product->id,
                'path' => $path,
                'is_cover' => true,
            ]);
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('products', 'public');

                ProductPhoto::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'is_cover' => false,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product moved to trash.');
    }

    public function trash()
    {
        $products = Product::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('admin.products.trash', compact('products'));
    }

    public function restore(string $id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->route('admin.products.trash')
            ->with('success', 'Product restored successfully.');
    }

    public function forceDelete(string $id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->forceDelete();

        return redirect()->route('admin.products.trash')
            ->with('success', 'Product permanently deleted.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        try {
            $import = new ProductImport;
            Excel::import($import, $request->file('file'));
        } catch (\Exception $e) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Import failed: ' . $e->getMessage());
        }

        return redirect()->route('admin.products.index')
            ->with('success', "Import complete. Added: {$import->addedCount} | Rejected (already exist): {$import->rejectedCount}");
    }
}

