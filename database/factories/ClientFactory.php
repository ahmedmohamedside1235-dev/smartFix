<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    public function definition(): array
    {
        $name = EgyptianData::name();

        return [
            'name' => $name,
            'email' => EgyptianData::email($name),
            'password' => bcrypt('123456789'),
            'gender' => fake()->randomElement(['Male', 'Female']),
            'birth_date' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'address' => EgyptianData::address(),
            'phone' => EgyptianData::phone(),
            'photo' => null,
            'wallet' => fake()->randomFloat(2, 0, 5000),
            'online' => fake()->boolean(),
            'is_banned' => false,
        ];
    }
}
