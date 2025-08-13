<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $products = [
            'Smartphone Samsung Galaxy', 'iPhone Pro Max', 'Laptop ASUS ROG', 'MacBook Air',
            'Nike Air Jordan', 'Adidas Ultraboost', 'Sony Headphones', 'Canon DSLR Camera',
            'Gaming Chair', 'Mechanical Keyboard', 'Wireless Mouse', 'Monitor 4K',
            'T-Shirt Cotton', 'Jeans Denim', 'Sneakers Running', 'Backpack Travel',
            'Coffee Maker', 'Blender Kitchen', 'Air Fryer', 'Rice Cooker',
            'Skincare Serum', 'Perfume Luxury', 'Watch Smartwatch', 'Sunglasses'
        ];
        
        $brands = [
            'Samsung', 'Apple', 'Nike', 'Adidas', 'Sony', 'Canon', 'ASUS', 'HP',
            'Dell', 'Lenovo', 'Xiaomi', 'Huawei', 'LG', 'Panasonic', 'Philips'
        ];
        
        $name = $this->faker->randomElement($products) . ' ' . $this->faker->word();
        $uniqueId = time() . mt_rand(100000, 999999) . uniqid();
        
        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . $uniqueId,
            'description' => $this->faker->paragraph(3),
            'base_price' => $this->faker->randomFloat(2, 50000, 5000000),
            'brand' => $this->faker->randomElement($brands),
            'is_active' => $this->faker->boolean(90),
        ];
    }
}