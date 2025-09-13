<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InterestPlace>
 */
class InterestPlaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'description' => $this->faker->sentence(10),
            'name' => $this->faker->company, // o puedes usar ->words(2, true) si prefieres algo más genérico
            'place_type' => $this->faker->randomElement(['Parque', 'Museo', 'Restaurante', 'Playa', 'Monumento']),
            'location' => $this->faker->address,
        ];
    }
}
