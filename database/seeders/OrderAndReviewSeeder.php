<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderAndReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = DB::table('users')->where('email', '!=', 'admin@candlekeep.test')->first();
        $product = DB::table('products')->first();

        if (! $user || ! $product) {
            return;
        }

        // Insert Order
        $orderId = DB::table('orders')->insertGetId([
            'user_id' => $user->id,
            'order_number' => 'ORD-' . date('YmdHis') . rand(1000, 9999),
            'total_amount' => $product->price,
            'status' => 'delivered',
            'payment_method' => 'cash_on_delivery',
            'shipping_address' => 'Sample Address, Manila',
            'notes' => 'Test order',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert Order Item (MATCHES YOUR ACTUAL DB)
        DB::table('order_items')->insert([
            'order_id' => $orderId,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => $product->price,
            'line_total' => $product->price,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert Transaction
        DB::table('transactions')->insert([
            'order_id' => $orderId,
            'status' => 'completed',
            'amount' => $product->price,
            'notes' => 'Sample completed transaction',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert or Update Review
        DB::table('reviews')->updateOrInsert(
            [
                'user_id' => $user->id,
                'product_id' => $product->id,
            ],
            [
                'rating' => 5,
                'comment' => 'Amazing book! Highly recommended.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );
    }
}