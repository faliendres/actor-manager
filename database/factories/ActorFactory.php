<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Actor>
 */
class ActorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'email' => $this->faker->unique()->safeEmail(),
            'description' => $this->faker->paragraph(3),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'address' => $this->faker->address(),
            'height' => $this->faker->randomElement(['5ft 6in', '5ft 8in', '6ft', '6ft 2in']),
            'weight' => $this->faker->randomElement(['150lbs', '170lbs', '180lbs', '200lbs']),
            'gender' => $this->faker->randomElement(['Male', 'Female', 'Non-binary']),
            'age' => $this->faker->numberBetween(18, 65),
        ];
    }
}
