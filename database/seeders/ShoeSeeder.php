<?php

namespace Database\Seeders;

use App\Models\Shoe;
use Illuminate\Database\Seeder;

/**
 * Populates the `shoes` table with initial sample inventory and direct image URLs.
 */
class ShoeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shoes = [
            [
                'name' => 'Air Force 1',
                'brand' => 'Nike',
                'category' => 'Running/Street',
                'size' => 9.5,
                'colorway' => 'Black',
                'price' => 149.99,
                'stock_quantity' => 14,
               
                'image_url' => 'https://images.unsplash.com/photo-1617963846230-bfabaaf48f0c?q=80&w=1025&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'is_featured' => true,
            ],
            [
                'name' => 'Air Max 90',
                'brand' => 'Nike',
                'category' => 'Lifestyle',
                'size' => 10.0,
                'colorway' => 'Red & Gray',
                'price' => 124.50,
                'stock_quantity' => 9,
                'image_url' => 'https://images.unsplash.com/photo-1603036050823-498a09efbe1b?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'is_featured' => true,
            ],
            [
                'name' => 'Timberland Boots',
                'brand' => 'Timberlands',
                'category' => 'Sneaker',
                'size' => 9.0,
                'colorway' => 'Mustard',
                'price' => 250.00,
                'stock_quantity' => 18,
                'image_url' => 'https://images.unsplash.com/photo-1729174457163-169712f5ed12?q=80&w=764&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'is_featured' => true,
            ],
            [
                'name' => 'Adidas Samba',
                'brand' => 'Adidas',
                'category' => 'Running',
                'size' => 10.5,
                'colorway' => 'Black & White',
                'price' => 169.00,
                'stock_quantity' => 6,
                'image_url' => 'https://images.unsplash.com/photo-1718220130188-428c7dc27fd2?q=80&w=1948&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
                'is_featured' => false,
            ],
        ];

        // updateOrCreate updates existing rows if name+brand+size already exist in MySQL
        foreach ($shoes as $shoeData) {
            Shoe::updateOrCreate(
                [
                    'name' => $shoeData['name'],
                    'brand' => $shoeData['brand'],
                    'size' => $shoeData['size'],
                ],
                $shoeData
            );
        }
    }
}