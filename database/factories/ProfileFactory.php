<?php

namespace Database\Factories;

use App\Models\Configuration;
use App\Models\InterestPlace;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gender' => $this->faker->randomElement(['Masculino', 'Femenino', 'Otro', null]),
            'profile_ph' => $this->faker->imageUrl(300, 300, 'people'), // Una imagen de perfil falsa
            'description' => $this->faker->paragraph,
            'nickname' => $this->faker->unique()->userName,
            'cyclist_type' => $this->faker->randomElement(['Urbano', 'Montañés', 'Carretero', 'Dominguero', 'Fixero']),
            'busy_routes' => $this->faker->numberBetween(0, 100),
            'achievements' => $this->faker->sentence(10),

            // Relaciones (¡asegúrate de tener datos en estas tablas o usa afterCreating para asociar!)
            'user_id' => User::factory(),
            'interest_place_id' => InterestPlace::factory(),
            'configuration_id' => Configuration::factory(),
        ];
    }
}
