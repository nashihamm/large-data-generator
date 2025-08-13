<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductVariantFactory extends Factory
{
    public function definition(): array
    {
        $colors = ['Red', 'Blue', 'Black', 'White', 'Green', 'Yellow', 'Purple', 'Orange', 'Pink', 'Gray'];
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '32GB', '64GB', '128GB', '256GB', '512GB'];
        
        return [
            'product_id' => Product::factory(),
            'sku' => strtoupper($this->faker->bothify('??###??###')) . time() . mt_rand(100, 999),
            'price' => $this->faker->randomFloat(2, 25000, 7500000),
            'stock' => $this->faker->numberBetween(0, 1000),
            'color' => $this->faker->randomElement($colors),
            'size' => $this->faker->randomElement($sizes),
            'attributes' => json_encode([
                'weight' => $this->faker->randomFloat(2, 0.1, 5.0) . 'kg',
                'dimensions' => $this->faker->numberBetween(10, 50) . 'x' . 
                              $this->faker->numberBetween(10, 50) . 'x' . 
                              $this->faker->numberBetween(5, 20) . 'cm',
                'material' => $this->faker->randomElement(['Plastic', 'Metal', 'Cotton', 'Leather', 'Glass']),
            ]),
        ];
    }
}