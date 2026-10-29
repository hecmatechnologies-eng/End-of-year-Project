<?php

namespace Database\Factories;

use App\Enums\AnimalSex;
use App\Enums\AnimalStatus;
use App\Enums\Species;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Animal>
 */
class AnimalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'tag_number' => fake()->unique()->bothify('TYLI-####-???'),
            'name' => fake()->firstName(),
            'species' => fake()->randomElement(Species::cases()),
            'breed' => fake()->optional()->word(),
            'sex' => fake()->randomElement(AnimalSex::cases()),
            'date_of_birth' => fake()->dateTimeBetween('-6 years', '-3 months'),
            'status' => AnimalStatus::Alive,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
