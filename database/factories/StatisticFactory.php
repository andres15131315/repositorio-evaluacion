<?php

namespace Database\Factories;

use App\Models\Statistic;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Statistic>
 */
class StatisticFactory extends Factory
{
    protected $model = Statistic::class;

    public function definition(): array
    {
        return [
            'total_rides' => $this->faker->numberBetween(0, 500),
            'total_distance' => $this->faker->randomFloat(2, 0, 2000),
            'total_time' => $this->faker->randomFloat(2, 0, 500),
            'calories_burned' => $this->faker->randomFloat(2, 0, 100000),
            'average_speed' => $this->faker->randomFloat(2, 10, 40),
            'user_id' => User::factory(),
        ];
    }
}
