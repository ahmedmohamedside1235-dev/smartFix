<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Fixer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement([
            'pending',
            'reviewing',
            'priced',
            'accepted',
            'refused',
            'finished',
        ]);

        return [
            'client_id' => Client::factory(),
            'fixer_id' => Fixer::factory(),
            'details' => fake()->randomElement([
                'The kitchen sink is leaking and needs repair.',
                'I need an electrician to check the living room lights.',
                'The bedroom door lock is not working properly.',
                'Please help me fix the water heater.',
                'The air conditioner needs cleaning and maintenance.',
                'I need help installing a new ceiling fan.',
            ]),
            'reviewing_cost' => fake()->numberBetween(50, 300),
            'scheduled_at' => fake()->dateTimeBetween('now', '+30 days'),
            'fixer_cost' => in_array($status, ['priced', 'accepted', 'finished'])
                ? fake()->randomFloat(2, 200, 2000) : null,
            'tools_cost' => in_array($status, ['priced', 'accepted', 'finished'])
                ? fake()->randomFloat(2, 50, 500) : null,
            'status' => $status,
            'notes' => $status === 'finished' ? fake()->randomElement([
                'The repair was completed successfully.',
                'All requested work has been completed.',
                'The customer confirmed that everything is working properly.',
            ]) : null,
            'rate' => $status === 'finished' ? fake()->numberBetween(1, 5) : null,
        ];
    }
}
