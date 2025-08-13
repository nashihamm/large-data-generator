<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShippingFactory extends Factory
{
    public function definition(): array
    {
        $couriers = ['JNE', 'J&T Express', 'SiCepat', 'Pos Indonesia', 'TIKI', 'Ninja Express', 'AnterAja'];
        $statuses = ['pending', 'picked_up', 'in_transit', 'delivered', 'returned'];
        $status = $this->faker->randomElement($statuses);
        
        $shippedAt = null;
        $deliveredAt = null;
        
        if (in_array($status, ['picked_up', 'in_transit', 'delivered', 'returned'])) {
            $shippedAt = $this->faker->dateTimeBetween('-15 days', '-1 day');
        }
        
        if ($status === 'delivered') {
            $deliveredAt = $this->faker->dateTimeBetween($shippedAt, 'now');
        }
        
        return [
            'order_id' => Order::factory(),
            'courier' => $this->faker->randomElement($couriers),
            'tracking_number' => $this->faker->numerify('##########'),
            'shipped_at' => $shippedAt,
            'delivered_at' => $deliveredAt,
            'status' => $status,
        ];
    }
}