<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Product::withTrashed()->with('category');

            return DataTables::eloquent($query)
                ->addColumn('cover', function (Product $product) {
                    if (! $product->cover_photo) {
                        return '';
                    }
                    $url = asset('storage/'.$product->cover_photo);
                    return '<img src="'.$url.'" alt="'.e($product->title).'" class="w-10 h-14 object-cover rounded-md border border-[#e6d7cc]" />';
                })
                ->addColumn('category', fn (Product $product) => $product->category->name ?? '—')
                ->addColumn('status', fn (Product $product) => $product->deleted_at ? 'Deleted' : 'Active')
                ->addColumn('actions', function (Product $product) {
                    return view('admin.products.partials.actions', compact('product'))->render();
                })
                ->rawColumns(['cover', 'actions'])
                ->toJson();
        }

        return view('admin.products.index');
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $product = new Product();

        return view('admin.products.create', compact('categories', 'product'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'cover_photo' => ['required', 'image', 'max:5120'],
            'photos.*' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('cover_photo')) {
            $data['cover_photo'] = $request->file('cover_photo')->store('products/covers', 'public');
        }

        $product = Product::create($data);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('products/gallery', 'public');
                ProductImage::create(['product_id' => $product->id, 'path' => $path]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $product->load('images');

        return view('admin.products.edit', compact('categories', 'product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'cover_photo' => ['nullable', 'image', 'max:5120'],
            'photos.*' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('cover_photo')) {
            if ($product->cover_photo) {
                Storage::disk('public')->delete($product->cover_photo);
            }
            $data['cover_photo'] = $request->file('cover_photo')->store('products/covers', 'public');
        }

        $product->update($data);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('products/gallery', 'public');
                ProductImage::create(['product_id' => $product->id, 'path' => $path]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product soft deleted.');
    }

    public function restore(int $product)
    {
        $model = Product::withTrashed()->findOrFail($product);
        $model->restore();

        return redirect()->route('admin.products.index')->with('success', 'Product restored.');
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls'],
        ]);

        Excel::import(new \App\Imports\ProductsImport, $request->file('file'));

        return redirect()->route('admin.products.index')->with('success', 'Products imported.');
    }
}

