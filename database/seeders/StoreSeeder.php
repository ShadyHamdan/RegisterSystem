<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Create categories
        $categories = [
            ['name' => 'Technology'],
            ['name' => 'Toys'],
            ['name' => 'Fashion'],
            ['name' => 'Food'],
            ['name' => 'Beauty'],
        ];

        // Map categories to their IDs
        $categoriesMapping = [];
        foreach ($categories as $categoryData) {
            $category = Category::create($categoryData);
            $categoriesMapping[$category->name] = $category->id;
        }

        // Create stores with their respective categories and additional details
        $stores = [
            // Food Stores
            [
                'name' => 'FreshMart',
                'location' => '12 Greenway Street, San Francisco',
                'description' => 'A fresh market offering the finest organic produce.',
                'is_open' => true,
                'category_id' => $categoriesMapping['Food'],
                'image_path' => 'images\stores\FreshMart_11zon.jpg',  // Image path for the store
            ],


            // Technology Stores
            [
                'name' => 'Digital Hub',
                'location' => '23 Silicon Alley, Seattle',
                'description' => 'Latest gadgets and accessories for all tech enthusiasts.',
                'is_open' => true,
                'category_id' => $categoriesMapping['Technology'],
                'image_path' => 'images\stores\Digital Hub_11zon.jpg',
            ],

            // Fashion Stores
            [
                'name' => 'Trendy Wear',
                'location' => '11 Style Street, Los Angeles',
                'description' => 'Latest fashion trends for men and women.',
                'is_open' => true,
                'category_id' => $categoriesMapping['Fashion'],
                'image_path' => 'images\stores\Trendy Wear_11zon.jpg',
            ],


            // Beauty Stores
            [
                'name' => 'Glow & Go',
                'location' => '33 Glamour Road, Las Vegas',
                'description' => 'Beauty products for a radiant and glowing skin.',
                'is_open' => true,
                'category_id' => $categoriesMapping['Beauty'],
                'image_path' => 'images\stores\Glow & Go_11zon.jpg',
            ],
            //Toys stores
            [
                'name' => ' tirangle toys',
                'location' => '33 Glamour Road, Las Vegas',
                'description' => 'nice toyes',
                'is_open' => true,
                'category_id' => $categoriesMapping['Toys'],
                'image_path' => 'images\stores\tirangle toys_11zon.jpg',
            ],

        ];

        // Insert stores into the database
        foreach ($stores as $storeData) {
            Store::create($storeData);
        }
    }
}
