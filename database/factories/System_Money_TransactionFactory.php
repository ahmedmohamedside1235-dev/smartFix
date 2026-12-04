<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\System_Money_Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<System_Money_Transaction>
 */
class System_Money_TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => null,
            'client_sender_id' => null,
            'receiver_type' => Client::class,
            'receiver_id' => Client::factory(),
            'type' => 'charge_wallet',
            'amount' => fake()->randomFloat(2, 200, 3000),
        ];
    }
}
