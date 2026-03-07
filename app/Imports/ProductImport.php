<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (! isset($row['title']) || ! isset($row['price'])) {
            return null;
        }

        $category = null;
        if (! empty($row['category'])) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($row['category'])],
                ['name' => $row['category']]
            );
        }

        $brand = null;
        if (! empty($row['brand'])) {
            $brand = Brand::firstOrCreate(
                ['slug' => Str::slug($row['brand'])],
                ['name' => $row['brand']]
            );
        }

        return new Product([
            'title' => $row['title'],
            'slug' => Str::slug($row['title']).'-'.Str::random(6),
            'description' => $row['description'] ?? null,
            'price' => $row['price'],
            'stock' => $row['stock'] ?? 0,
            'status' => $row['status'] ?? 'active',
            'category_id' => $category?->id,
            'brand_id' => $brand?->id,
        ]);
    }
}

