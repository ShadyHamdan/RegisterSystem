<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Store;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stores = Store::all();

        // التحقق من وجود متاجر
        if ($stores->isEmpty()) {
            $this->command->info('No stores found. Please run StoreSeeder first.');
            return;
        }

        $categories = [
            ['name' => 'Technology'],
            ['name' => 'Toys'],
            ['name' => 'Fashion'],
            ['name' => 'Food'],
            ['name' => 'Beauty'],
        ];

        $categoriesMapping = [];
        foreach ($categories as $categoryData) {
            $category = Category::firstOrCreate($categoryData);
            $categoriesMapping[$category->name] = $category->id;
        }

        // إضافة منتجات ثابتة بناءً على التصنيف
        foreach ($stores as $store) {
            switch ($store['category_id']) {
                case $categoriesMapping['Food']:
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Nutella Hazelnut Spread',
                        'description' => 'Creamy hazelnut spread perfect for breakfast and desserts.',
                        'price' => 5.99,
                        'quantity' => 50,
                        'is_available' => true,
                        'has_discount' => false,
                        'discount_amount' => null,
                        'image' => 'images\products\Nutella-Hazelnut-Spread.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Kelloggs Corn Flakes',
                        'description' => 'Classic and crispy breakfast cereal made from corn.',
                        'price' => 3.99,
                        'quantity' => 100,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 0.50,
                        'image' => 'images\products\Kelloggs Corn Flakes_11zon.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Coca-Cola',
                        'description' => 'Refreshing and fizzy soft drink loved worldwide.',
                        'price' => 1.50,
                        'quantity' => 200,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 0.20,
                        'image' => 'images\products\Coca-Cola_11zon.jpg',
                    ]);
                    break;
                case $categoriesMapping['Technology']:
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Apple iPhone 14',
                        'description' => 'Latest smartphone from Apple with advanced features.',
                        'price' => 999.99,
                        'quantity' => 20,
                        'is_available' => true,
                        'has_discount' => false,
                        'discount_amount' => null,
                        'image' => 'images\products\Apple iPhone 14_11zon.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Samsung Galaxy Buds',
                        'description' => 'Wireless earbuds with excellent sound quality and noise cancellation.',
                        'price' => 149.99,
                        'quantity' => 50,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 20.00,
                        'image' => 'images\products\Samsung-Galaxy-Buds.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Dell XPS 13 Laptop',
                        'description' => 'High-performance ultrabook with a stunning display.',
                        'price' => 1299.99,
                        'quantity' => 15,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 100.00,
                        'image' => 'images\products\Dell XPS 13 Laptop_11zon.jpg',
                    ]);
                    break;

                case $categoriesMapping['Fashion']:
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Levis 501 Jeans',
                        'description' => 'Iconic straight-fit jeans made from high-quality denim.',
                        'price' => 89.99,
                        'quantity' => 40,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 10.00,
                        'image' => 'images\products\Levis 501 Jeans_11zon.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Nike Air Force 1',
                        'description' => 'Classic sneakers with timeless style and comfort.',
                        'price' => 99.99,
                        'quantity' => 30,
                        'is_available' => true,
                        'has_discount' => false,
                        'discount_amount' => null,
                        'image' => 'images\products\Nike-Air-Force-1.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Ray-Ban Aviator Sunglasses',
                        'description' => 'Stylish sunglasses offering superior UV protection.',
                        'price' => 149.99,
                        'quantity' => 20,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 20.00,
                        'image' => 'images\products\Ray-Ban-Aviator-Sunglasses.jpg',
                    ]);
                    break;

                case $categoriesMapping['Toys']:
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'LEGO Classic Bricks',
                        'description' => 'Creative building bricks for endless play and imagination.',
                        'price' => 29.99,
                        'quantity' => 100,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 5.00,
                        'image' => 'images\products\LEGO Classic Bricks_11zon.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Barbie Doll',
                        'description' => 'Classic Barbie doll with beautiful outfits.',
                        'price' => 19.99,
                        'quantity' => 60,
                        'is_available' => true,
                        'has_discount' => false,
                        'discount_amount' => null,
                        'image' => 'images\products\Barbie Doll_11zon.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Hot Wheels Car Set',
                        'description' => 'Set of die-cast cars for racing and collecting.',
                        'price' => 14.99,
                        'quantity' => 80,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 2.00,
                        'image' => 'images\products\Hot Wheels Car Set_11zon.jpg',
                    ]);
                    break;

                case $categoriesMapping['Beauty']:
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'LOréal Paris Moisturizer',
                        'description' => 'Hydrating moisturizer for glowing and soft skin.',
                        'price' => 14.99,
                        'quantity' => 60,
                        'is_available' => true,
                        'has_discount' => false,
                        'discount_amount' => null,
                        'image' => 'images\products\LOréal-Paris-Moisturizer.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Maybelline Mascara',
                        'description' => 'Waterproof mascara for voluminous and long lashes.',
                        'price' => 9.99,
                        'quantity' => 50,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 1.50,
                        'image' => 'images\products\Maybelline-Mascara.jpg',
                    ]);
                    Product::create([
                        'store_id' => $store->id,
                        'name' => 'Chanel No. 5 Perfume',
                        'description' => 'Iconic and luxurious perfume with a timeless fragrance.',
                        'price' => 129.99,
                        'quantity' => 30,
                        'is_available' => true,
                        'has_discount' => true,
                        'discount_amount' => 20.00,
                        'image' => 'images\products\Chanel No. 5 Perfume_11zon.jpg',
                    ]);
                    break;
            }


        }

        $this->command->info('Products added successfully!');
    }
}
