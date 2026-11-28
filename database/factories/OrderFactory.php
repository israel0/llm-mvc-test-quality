<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = 200.00;

        return [
            'user_id' => User::factory(),
            'status' => 'pending',
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'discount_amount' => 0,
        ];
    }
}