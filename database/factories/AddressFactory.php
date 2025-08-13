<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    public function definition(): array
    {
        $provinces = [
            'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur', 'Banten',
            'Yogyakarta', 'Bali', 'Sumatera Utara', 'Sumatera Barat', 'Sumatera Selatan'
        ];
        
        $cities = [
            'Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Semarang', 'Makassar',
            'Palembang', 'Tangerang', 'Depok', 'Bekasi', 'Bogor', 'Yogyakarta'
        ];
        
        $labels = ['Home', 'Office', 'Apartment', 'Parents House', 'Work'];
        
        return [
            'user_id' => User::factory(),
            'label' => $this->faker->randomElement($labels),
            'province' => $this->faker->randomElement($provinces),
            'city' => $this->faker->randomElement($cities),
            'postal_code' => $this->faker->numerify('#####'),
            'full_address' => $this->faker->address(),
        ];
    }
}