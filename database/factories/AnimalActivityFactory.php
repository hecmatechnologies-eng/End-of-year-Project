<?php

namespace Database\Factories;

use App\Enums\ActivityType;
use App\Models\Animal;
use App\Models\AnimalActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AnimalActivity>
 */
class AnimalActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'animal_id' => Animal::factory(),
            'user_id' => User::factory(),
            'type' => fake()->randomElement([ActivityType::Vaccination, ActivityType::Treatment]),
            'occurred_on' => fake()->dateTimeBetween('-1 year'),
            'amount' => null,
            'notes' => fake()->sentence(),
        ];
    }

    /**
     * Indicate that the activity is a sale with a price.
     */
    public function sale(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ActivityType::Sale,
            'amount' => fake()->numberBetween(150000, 2500000),
        ]);
    }
}
