<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = DB::table('categories')->pluck('id', 'slug');
        $brandIds = DB::table('brands')->pluck('id', 'slug');

        $products = [
            [
                'title' => 'The Fellowship of the Ring',
                'category_slug' => 'fantasy',
                'brand_slug' => 'harpercollins',
                'price' => 799.00,
            ],
            [
                'title' => 'The Two Towers',
                'category_slug' => 'fantasy',
                'brand_slug' => 'harpercollins',
                'price' => 799.00,
            ],
            [
                'title' => 'The Return of the King',
                'category_slug' => 'fantasy',
                'brand_slug' => 'harpercollins',
                'price' => 899.00,
            ],
            [
                'title' => 'A Brief History of Time',
                'category_slug' => 'non-fiction',
                'brand_slug' => 'bantam-books',
                'price' => 599.00,
            ],
        ];

        foreach ($products as $data) {
            $slug = Str::slug($data['title']);

            DB::table('products')->updateOrInsert(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'slug' => $slug,
                    'description' => 'Sample description for ' . $data['title'],
                    'category_id' => $categoryIds[$data['category_slug']] ?? $categoryIds->first(),
                    'brand_id' => $brandIds[$data['brand_slug']] ?? $brandIds->first(),
                    'price' => $data['price'],
                    'stock' => 10,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }
    }
}

