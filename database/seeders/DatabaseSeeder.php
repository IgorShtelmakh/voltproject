<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Manufacturer;
use App\Models\Distributor;
use App\Models\Product;
use App\Models\Item;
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
        // Create Users
        User::factory(20)->create();

        User::factory()->create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
        ]);

        // Create Admin
        Admin::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create Manufacturers
        $manufacturers = Manufacturer::factory(15)->create();

        // Create Distributors
        $distributors = Distributor::factory(10)->create();

        // Create Products for manufacturers
        foreach ($manufacturers as $manufacturer) {
            $products = Product::factory(rand(3, 8))->create([
                'manufacturer_id' => $manufacturer->id,
            ]);

            // Create Items (offers) for each product
            foreach ($products as $product) {
                foreach ($distributors->random(rand(2, 5)) as $distributor) {
                    Item::factory()->create([
                        'product_id' => $product->id,
                        'distributor_id' => $distributor->id,
                    ]);
                }
            }
        }
    }
}
