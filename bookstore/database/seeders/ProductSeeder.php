<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'title' => 'Laravel Mastery Course',
                'description' => 'Learn Laravel from beginner to advanced. Master routing, middleware, eloquent ORM, and more.',
                'price' => 49.99,
                'category' => 'Web Development',
            ],
            [
                'title' => 'React Fundamentals',
                'description' => 'Complete guide to React. Learn hooks, state management, and build modern web applications.',
                'price' => 39.99,
                'category' => 'Web Development',
            ],
            [
                'title' => 'Python for Data Science',
                'description' => 'Master Python for data analysis and visualization using Pandas, NumPy, and Matplotlib.',
                'price' => 44.99,
                'category' => 'Data Science',
            ],
            [
                'title' => 'Machine Learning Algorithms',
                'description' => 'Deep dive into machine learning algorithms including supervised and unsupervised learning.',
                'price' => 59.99,
                'category' => 'Machine Learning',
            ],
            [
                'title' => 'Docker and Kubernetes',
                'description' => 'Learn containerization and orchestration with Docker and Kubernetes for production deployments.',
                'price' => 54.99,
                'category' => 'DevOps',
            ],
            [
                'title' => 'Mobile App Development with Flutter',
                'description' => 'Build beautiful mobile apps for iOS and Android using Flutter and Dart.',
                'price' => 44.99,
                'category' => 'Mobile Development',
            ],
            [
                'title' => 'JavaScript Complete Guide',
                'description' => 'Complete JavaScript guide covering ES6+, async programming, and advanced concepts.',
                'price' => 34.99,
                'category' => 'Programming',
            ],
            [
                'title' => 'UI/UX Design Principles',
                'description' => 'Learn design principles, color theory, typography, and create stunning user interfaces.',
                'price' => 29.99,
                'category' => 'Design',
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where('name', $productData['category'])->first();
            
            if ($category) {
                Product::firstOrCreate(
                    ['title' => $productData['title']],
                    [
                        'description' => $productData['description'],
                        'price' => $productData['price'],
                        'category_id' => $category->id,
                    ]
                );
            }
        }
    }
}
