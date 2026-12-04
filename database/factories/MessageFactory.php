<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Fixer;
use App\Models\Message;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'sender_id' => Client::factory()->create()->id,
            'sender_type' => Client::class,
            'receiver_id' => Fixer::factory()->create()->id,
            'receiver_type' => Fixer::class,
            'message' => fake()->randomElement([
                'Hello, I would like to ask about the service.',
                'What time would be suitable for the visit?',
                'Thank you for your help.',
                'Could you please confirm the estimated cost?',
                'I will be available tomorrow afternoon.',
            ]),
        ];
    }
}
