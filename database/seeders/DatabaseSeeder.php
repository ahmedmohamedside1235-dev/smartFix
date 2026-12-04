<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Client;
use App\Models\Favorite_Fixer;
use App\Models\Fixer;
use App\Models\Order;
use App\Models\Message;
use App\Models\System_Money_Transaction;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Admins
        Admin::factory()->create([
            'name' => 'Ahmed Mohamed',
            'email' => 'ahmed.mohamed.admin@gmail.com',
            'password' => bcrypt('123456789'),
            'gender' => 'male',
            'email_verified_at' => now(),
            'online' => true,
            'is_banned' => false,
        ]);

        Admin::factory(10)->create();

        // 2. Clients and Fixers
        $clients = Client::factory(20)->create();
        $fixers = Fixer::factory(15)->create();

        // 3. Orders
        $orders = Order::factory(200)
            ->state(fn () => [
                'client_id' => $clients->random()->id,
                'fixer_id' => $fixers->random()->id,
            ])
            ->create();

        // 4. Client Wallet Transactions
        foreach ($clients as $client) {
            $chargesCount = rand(15, 30);

            for ($i = 0; $i < $chargesCount; $i++) {
                $createdAt = fake()->dateTimeBetween('-12 months', 'now');

                System_Money_Transaction::create([
                    'id' => (string) Str::uuid(),
                    'order_id' => null,
                    'client_sender_id' => null,
                    'receiver_type' => Client::class,
                    'receiver_id' => $client->id,
                    'type' => 'charge_wallet',
                    'amount' => fake()->randomFloat(2, 200, 3000),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }

        // 5. Favorite Fixers
        foreach ($clients as $client) {
            $favoriteFixers = $fixers->random(rand(1, 3));

            foreach ($favoriteFixers as $fixer) {
                Favorite_Fixer::firstOrCreate([
                    'client_id' => $client->id,
                    'fixer_id' => $fixer->id,
                ]);
            }
        }

        // 6. Messages
        foreach ($orders as $order) {
            $count = rand(2, 6);

            for ($i = 0; $i < $count; $i++) {
                $isClientSender = $i % 2 === 0;

                Message::create([
                    'order_id' => $order->id,
                    'sender_id' => $isClientSender
                        ? $order->client_id
                        : $order->fixer_id,
                    'sender_type' => $isClientSender
                        ? Client::class
                        : Fixer::class,
                    'receiver_id' => $isClientSender
                        ? $order->fixer_id
                        : $order->client_id,
                    'receiver_type' => $isClientSender
                        ? Fixer::class
                        : Client::class,
                    'message' => fake()->randomElement([
                        'Hello, I would like to ask about the service.',
                        'What time would be suitable for the visit?',
                        'Thank you for your help.',
                        'Could you please confirm the estimated cost?',
                        'I will be available tomorrow afternoon.',
                        'The work has been completed. Thank you!',
                    ]),
                ]);
            }
        }

        // 7. Order Transactions
        foreach ($orders as $order) {
            $createdAt = fake()->dateTimeBetween('-12 months', 'now');

            // Refused Orders
            if ($order->status === 'refused') {
                System_Money_Transaction::create([
                    'id' => (string) Str::uuid(),
                    'order_id' => $order->id,
                    'client_sender_id' => $order->client_id,
                    'receiver_type' => null,
                    'receiver_id' => null,
                    'type' => 'platform_commission',
                    'amount' => $order->reviewing_cost,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }

            // Accepted and Finished Orders
            elseif (in_array($order->status, ['accepted', 'finished'])) {
                // Fixer Earnings
                System_Money_Transaction::create([
                    'id' => (string) Str::uuid(),
                    'order_id' => $order->id,
                    'client_sender_id' => $order->client_id,
                    'receiver_type' => Fixer::class,
                    'receiver_id' => $order->fixer_id,
                    'type' => 'fixer_earning',
                    'amount' => $order->fixer_cost,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                // Platform Commission
                System_Money_Transaction::create([
                    'id' => (string) Str::uuid(),
                    'order_id' => $order->id,
                    'client_sender_id' => $order->client_id,
                    'receiver_type' => null,
                    'receiver_id' => null,
                    'type' => 'platform_commission',
                    'amount' => $order->tools_cost,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }
    }
}
