<?php

namespace Database\Factories;

use App\Enums\ListingStatus;
use App\Models\Animal;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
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
            'asking_price' => fake()->numberBetween(150000, 2500000),
            'currency' => 'UGX',
            'description' => fake()->paragraph(),
            'messages_enabled' => true,
            'status' => ListingStatus::Active,
            'sold_at' => null,
        ];
    }

    /**
     * Indicate that the listing has been sold.
     */
    public function sold(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ListingStatus::Sold,
            'sold_at' => now(),
        ]);
    }

    /**
     * Indicate that messages are disabled on the listing.
     */
    public function withoutMessages(): static
    {
        return $this->state(fn (array $attributes) => [
            'messages_enabled' => false,
        ]);
    }
}
