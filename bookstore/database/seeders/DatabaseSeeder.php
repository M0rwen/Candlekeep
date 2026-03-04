<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles first
        $this->call(RoleSeeder::class);
        
        // Seed categories and products
        $this->call(CategorySeeder::class);
        $this->call(ProductSeeder::class);

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@candlekeep.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('admin123'),
                'email_verified_at' => now(),
                'role' => 'admin',
                'status' => 'active',
            ]
        );
        $admin->roles()->syncWithoutDetaching([Role::where('name', 'admin')->first()->id]);

        // Create test customer
        $customer = User::firstOrCreate(
            ['email' => 'customer@candlekeep.com'],
            [
                'name' => 'Test Customer',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'role' => 'customer',
                'status' => 'active',
            ]
        );
        $customer->roles()->syncWithoutDetaching([Role::where('name', 'customer')->first()->id]);
    }
}
