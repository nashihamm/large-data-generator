<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $categories = [
            'Electronics', 'Fashion', 'Home & Garden', 'Sports & Outdoors', 'Books',
            'Beauty & Personal Care', 'Automotive', 'Toys & Games', 'Health & Wellness',
            'Food & Beverages', 'Office Supplies', 'Pet Supplies', 'Baby & Kids',
            'Jewelry & Accessories', 'Music & Movies', 'Travel & Luggage', 'Computers',
            'Mobile Phones', 'Cameras', 'Gaming', 'Furniture', 'Kitchen', 'Clothing',
            'Shoes', 'Bags', 'Watches', 'Skincare', 'Makeup', 'Fitness', 'Outdoor',
            'Tools', 'Garden', 'Appliances', 'Art & Crafts', 'Stationery', 'Medical',
            'Industrial', 'Construction', 'Agriculture', 'Marine', 'Aviation', 'Energy',
            'Textiles', 'Chemicals', 'Pharmaceuticals', 'Biotechnology', 'Robotics',
            'AI & Machine Learning', 'Virtual Reality', 'Augmented Reality', 'IoT Devices',
            'Smart Home', 'Wearable Tech', 'Drones', '3D Printing', 'Renewable Energy'
        ];
        
        $name = $this->faker->randomElement($categories) . ' ' . $this->faker->words(2, true) . ' ' . uniqid();
        
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(10),
        ];
    }
}