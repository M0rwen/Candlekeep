<?php

namespace App\Imports;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductImport implements ToCollection, WithHeadingRow
{
    /**
     * Process the entire sheet as a collection so we can use
     * updateOrCreate (upsert) instead of always inserting new rows.
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $rowObj) {
            // Cast to a plain array so array-access is well-typed
            $row = $rowObj->toArray();
            // ── 1. Skip rows without a title or author (brand) ──────────
            $title  = trim($row['title']  ?? '');
            $author = trim($row['author'] ?? $row['brand'] ?? '');

            if ($title === '' || $author === '') {
                continue;
            }

            // ── 2. Resolve (or auto-create) the brand/author ─────────────
            $brand = Brand::firstOrCreate(
                ['slug' => Str::slug($author)],
                ['name' => $author]
            );

            // ── 3. Resolve (or auto-create) the category ─────────────────
            $category = null;
            $rawCategory = trim($row['category'] ?? '');
            if ($rawCategory !== '') {
                $category = Category::firstOrCreate(
                    ['slug' => Str::slug($rawCategory)],
                    ['name' => $rawCategory]
                );
            }

            // ── 4. Upsert: match on title + brand_id ─────────────────────
            //    If the product exists → update its fields.
            //    If it doesn't exist  → create it with a fresh slug.
            $existing = Product::withTrashed()
                ->where('title', $title)
                ->where('brand_id', $brand->id)
                ->first();

            $attributes = [
                'description' => $row['description'] ?? null,
                'price'       => is_numeric($row['price'] ?? null) ? (float) $row['price'] : 0,
                'stock'       => is_numeric($row['stock'] ?? null) ? (int) $row['stock']   : 0,
                'status'      => in_array($row['status'] ?? '', ['active', 'archived', 'draft'])
                                    ? $row['status']
                                    : 'active',
                'category_id' => $category?->id,
                'brand_id'    => $brand->id,
            ];

            if ($existing) {
                // Restore if soft-deleted, then update
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update($attributes);
            } else {
                Product::create(array_merge($attributes, [
                    'title' => $title,
                    'slug'  => Str::slug($title) . '-' . Str::random(6),
                ]));
            }
        }
    }
}
