<?php

namespace Database\Factories;

use App\Models\Fixer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fixer>
 */
class FixerFactory extends Factory
{
    public function definition(): array
    {
        $name = EgyptianData::name();

        return [
            'name' => $name,
            'email' => EgyptianData::email($name),
            'password' => bcrypt('123456789'),
            'gender' => fake()->randomElement(['Male', 'Female']),
            'birth_date' => fake()->dateTimeBetween('-50 years', '-20 years')->format('Y-m-d'),
            'specialty' => fake()->randomElement([
                'Carpenter',
                'Plumber',
                'Electrician',
                'House Cleaner',
            ]),
            'bio' => fake()->randomElement([
                'Experienced technician providing reliable home maintenance services.',
                'Professional handyman focused on quality work and customer satisfaction.',
                'Skilled home repair specialist with experience in residential projects.',
                'Friendly and reliable service provider available for home repairs.',
            ]),
            'phone' => EgyptianData::phone(),
            'photo' => null,
            'approved' => fake()->boolean(80),
            'reviewing_cost' => fake()->numberBetween(50, 300),
            'city' => EgyptianData::city(),
            'wallet' => fake()->randomFloat(2, 0, 5000),
            'rate' => fake()->randomElement([1, 2, 3, 4, 5, null]),
            'online' => fake()->boolean(),
            'is_banned' => false,
        ];
    }
}
