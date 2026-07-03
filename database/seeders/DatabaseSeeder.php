<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\LabelType;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@aquabrand.com',
            'mobile'   => '9999999999',
            'role'     => 'admin',
            'password' => Hash::make('Admin@123'),
        ]);

        // Create Sales Executive
        User::create([
            'name'     => 'Sales Executive',
            'email'    => 'sales@aquabrand.com',
            'mobile'   => '9888888888',
            'role'     => 'sales_executive',
            'password' => Hash::make('Sales@123'),
        ]);

        // Create Accounts Executive
        User::create([
            'name'     => 'Accounts Executive',
            'email'    => 'accounts@aquabrand.com',
            'mobile'   => '9777777777',
            'role'     => 'accounts_executive',
            'password' => Hash::make('Accounts@123'),
        ]);

        // Seed Label Types
        $labelTypes = [
            ['label_name' => 'Round Label',       'description' => 'Standard round label for regular bottles'],
            ['label_name' => 'Long Label',         'description' => 'Full wrap-around label for tall bottles'],
            ['label_name' => 'Transparent Label',  'description' => 'Clear transparent label for premium look'],
            ['label_name' => 'Premium Label',      'description' => 'High-quality premium label with special finish'],
        ];
        foreach ($labelTypes as $lt) {
            LabelType::create($lt);
        }

        // Seed Standard Products
        $products = [
            ['product_name' => 'AquaBrand 250ml', 'product_type' => 'standard', 'bottle_shape' => 'round',   'bottle_capacity' => '250ml', 'unit_price' => 8.00],
            ['product_name' => 'AquaBrand 500ml', 'product_type' => 'standard', 'bottle_shape' => 'round',   'bottle_capacity' => '500ml', 'unit_price' => 12.00],
            ['product_name' => 'AquaBrand 1L',    'product_type' => 'standard', 'bottle_shape' => 'square',  'bottle_capacity' => '1L',    'unit_price' => 20.00],
            ['product_name' => 'AquaBrand 2L',    'product_type' => 'standard', 'bottle_shape' => 'premium', 'bottle_capacity' => '2L',    'unit_price' => 30.00],
            ['product_name' => 'Custom 250ml',    'product_type' => 'custom',   'bottle_shape' => 'round',   'bottle_capacity' => '250ml', 'unit_price' => 12.00],
            ['product_name' => 'Custom 500ml',    'product_type' => 'custom',   'bottle_shape' => 'round',   'bottle_capacity' => '500ml', 'unit_price' => 18.00],
            ['product_name' => 'Custom 1L',       'product_type' => 'custom',   'bottle_shape' => 'square',  'bottle_capacity' => '1L',    'unit_price' => 28.00],
        ];
        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
