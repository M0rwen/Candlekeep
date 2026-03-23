<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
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

        $sourceDir = base_path('BookCovers');
        $storageDir = storage_path('app/public/products');

        if (!File::exists($storageDir)) {
            File::makeDirectory($storageDir, 0755, true);
        }

        $products = [
            ['title' => '1984', 'category_slug' => 'science-fiction', 'brand_slug' => 'penguin-random-house', 'price' => 599.00, 'image' => '1984.jpg'],
            ['title' => 'American Gods', 'category_slug' => 'fantasy', 'brand_slug' => 'harpercollins', 'price' => 799.00, 'image' => 'americangods.jpg'],
            ['title' => 'Atomic Habits', 'category_slug' => 'non-fiction', 'brand_slug' => 'hachette', 'price' => 499.00, 'image' => 'atomic-habits-tiny-changes-remarkable-results.jpg'],
            ['title' => 'The Blade Itself', 'category_slug' => 'fantasy', 'brand_slug' => 'macmillan', 'price' => 699.00, 'image' => 'bladeitself.jpg'],
            ['title' => 'Brave New World', 'category_slug' => 'science-fiction', 'brand_slug' => 'simon-schuster', 'price' => 549.00, 'image' => 'bravenewworld.jpg'],
            ['title' => 'The Color of Magic', 'category_slug' => 'fantasy', 'brand_slug' => 'penguin-random-house', 'price' => 650.00, 'image' => 'colorofmagic.jpg'],
            ['title' => 'Dune', 'category_slug' => 'science-fiction', 'brand_slug' => 'harpercollins', 'price' => 899.00, 'image' => 'Dune.jpg'],
            ['title' => "Ender's Game", 'category_slug' => 'science-fiction', 'brand_slug' => 'penguin-random-house', 'price' => 799.00, 'image' => "Ender's_game_cover_ISBN_0312932081.jpg"],
            ['title' => 'Mistborn', 'category_slug' => 'fantasy', 'brand_slug' => 'macmillan', 'price' => 749.00, 'image' => 'finalempire.jpg'],
            ['title' => 'Foundation', 'category_slug' => 'science-fiction', 'brand_slug' => 'hachette', 'price' => 699.00, 'image' => 'foundation.jpg'],
            ['title' => 'A Game of Thrones', 'category_slug' => 'fantasy', 'brand_slug' => 'harpercollins', 'price' => 999.00, 'image' => 'gameofthrones.jpg'],
            ['title' => "The Ultimate Hitchhiker's Guide to the Galaxy", 'category_slug' => 'science-fiction', 'brand_slug' => 'simon-schuster', 'price' => 549.00, 'image' => 'hitchhiker.jpg'],
            ['title' => 'Sapiens: A Brief History of Humankind', 'category_slug' => 'non-fiction', 'brand_slug' => 'penguin-random-house', 'price' => 649.00, 'image' => 'humankind.jpg'],
            ['title' => 'Neuromancer', 'category_slug' => 'science-fiction', 'brand_slug' => 'hachette', 'price' => 699.00, 'image' => 'neuromancer.jpg'],
            ['title' => 'Ready Player One', 'category_slug' => 'science-fiction', 'brand_slug' => 'simon-schuster', 'price' => 679.00, 'image' => 'ready-player-one.jpg'],
            ['title' => "Harry Potter and the Sorcerer's Stone", 'category_slug' => 'fantasy', 'brand_slug' => 'penguin-random-house', 'price' => 899.00, 'image' => 'sorcerer stone.jpg'],
            ['title' => 'The Left Hand of Darkness', 'category_slug' => 'science-fiction', 'brand_slug' => 'macmillan', 'price' => 599.00, 'image' => 'the-left-hand-of-darkness-1.jpg'],
            ['title' => 'The Martian', 'category_slug' => 'science-fiction', 'brand_slug' => 'hachette', 'price' => 699.00, 'image' => 'themartian.jpg'],
            ['title' => 'The Way of Kings', 'category_slug' => 'fantasy', 'brand_slug' => 'harpercollins', 'price' => 899.00, 'image' => 'wayofkings.jpg'],
        ];

        foreach ($products as $data) {
            $slug = Str::slug($data['title']);

            DB::table('products')->updateOrInsert(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'slug' => $slug,
                    'description' => 'Sample description for ' . $data['title'] . '. A popular title with strong reviews.',
                    'category_id' => $categoryIds[$data['category_slug']] ?? $categoryIds->first(),
                    'brand_id' => $brandIds[$data['brand_slug']] ?? $brandIds->first(),
                    'price' => $data['price'],
                    'stock' => 10,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );

            $product = DB::table('products')->where('slug', $slug)->first();

            if ($product && !empty($data['image'])) {
                $sourceImage = $sourceDir . DIRECTORY_SEPARATOR . $data['image'];

                if (File::exists($sourceImage)) {
                    $extension = pathinfo($data['image'], PATHINFO_EXTENSION);
                    $destFilename = Str::slug($data['title']) . '.' . $extension;
                    $destPath = $storageDir . DIRECTORY_SEPARATOR . $destFilename;
                    if (!File::exists($destPath)) {
                        File::copy($sourceImage, $destPath);
                    }

                    $photoPath = 'products/' . $destFilename;

                    DB::table('product_photos')->updateOrInsert(
                        ['product_id' => $product->id, 'is_cover' => true],
                        [
                            'path' => $photoPath,
                            'is_cover' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ],
                    );
                }
            }
        }
    }
}

