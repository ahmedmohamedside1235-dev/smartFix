<?php

namespace Database\Factories;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Admin>
 */
class AdminFactory extends Factory
{
    public function definition(): array
    {
        $name = EgyptianData::name();

        return [
            'name' => $name,
            'email' => EgyptianData::email($name),
            'password' => bcrypt('123456789'),
            'gender' => fake()->randomElement(['male', 'female']),
            'photo' => null,
            'email_verified_at' => now(),
            'online' => fake()->boolean(),
            'is_banned' => false,
        ];
    }
}
