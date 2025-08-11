<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProductModel;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create specific users with roles
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'), // Change to something secure
            'user_type' => 'admin',
        ]);

        $sellers = collect();
        for ($i = 1; $i <= 3; $i++) {
            $sellers->push(User::create([
                'name' => "Seller User $i",
                'email' => "seller$i@gmail.com",
                'password' => bcrypt('12345678'),
                'user_type' => 'seller',
            ]));
        }

        $customer =  User::create([
            'name' => 'Customer User',
            'email' => 'customer@gmail.com',
            'password' => bcrypt('12345678'),
            'user_type' => 'customer',
        ]);
        ProductModel::factory(10)->create([
            'vendor_id' => $sellers->random()->id
        ])->each(function ($product) use ($sellers) {
            $product->update([
                'vendor_id' => $sellers->random()->id
            ]);
        });
    }
}
