<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Favorite_Fixer;
use App\Models\Fixer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Favorite_Fixer>
 */
class FavoriteFixerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'fixer_id' => Fixer::factory(),
        ];
    }
}
