<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CouponFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('SAVE##')),
            'percentage' => 10,
            'is_active' => true,
            'expires_at' => now()->addDay(),
        ];
    }
}