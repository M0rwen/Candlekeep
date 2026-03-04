<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (! isset($row['title']) || ! isset($row['price'])) {
            return null;
        }

        $category = null;
        if (! empty($row['category'])) {
            $category = Category::firstOrCreate(['name' => $row['category']]);
        }

        return new Product([
            'title' => $row['title'],
            'author' => $row['author'] ?? null,
            'description' => $row['description'] ?? null,
            'price' => $row['price'],
            'stock' => $row['stock'] ?? 0,
            'category_id' => $category?->id ?? Category::first()->id ?? null,
        ]);
    }
}

