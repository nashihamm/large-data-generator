<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $subtotal = $this->faker->randomFloat(2, 50000, 2000000);
        $taxAmount = $subtotal * 0.11; // 11% tax
        $shippingCost = $this->faker->randomFloat(2, 10000, 50000);
        $total = $subtotal + $taxAmount + $shippingCost;
        
        return [
            'user_id' => User::factory(),
            'address_id' => Address::factory(),
            'status' => $this->faker->randomElement($statuses),
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'shipping_cost' => $shippingCost,
            'total' => $total,
        ];
    }
}