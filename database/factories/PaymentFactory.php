<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        $statuses = ['pending', 'paid', 'failed', 'refunded'];
        $methods = ['credit_card', 'bank_transfer', 'e_wallet', 'cod', 'virtual_account'];
        $status = $this->faker->randomElement($statuses);
        
        return [
            'order_id' => Order::factory(),
            'status' => $status,
            'paid_at' => $status === 'paid' ? $this->faker->dateTimeBetween('-30 days', 'now') : null,
            'method' => $this->faker->randomElement($methods),
            'amount' => $this->faker->randomFloat(2, 50000, 2000000),
            'transaction_id' => $this->faker->unique()->numerify('TXN###########'),
        ];
    }
}