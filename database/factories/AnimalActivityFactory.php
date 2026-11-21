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
            'disease' => null,
            'drug_administered' => null,
            'dosage' => null,
            'occurred_on' => fake()->dateTimeBetween('-1 year'),
            'next_due_date' => null,
            'amount' => null,
            'administered_by' => fake()->optional()->name(),
            'batch_number' => null,
            'notes' => fake()->sentence(),
            'metadata' => null,
        ];
    }

    /**
     * Indicate that the activity is a vaccination.
     */
    public function vaccination(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ActivityType::Vaccination,
            'disease' => fake()->randomElement(['Foot-and-Mouth Disease (FMD)', 'Anthrax', 'Blackleg', 'CBPP', 'Lumpy Skin Disease']),
            'drug_administered' => fake()->randomElement(['Aftovaxpur', 'Blanthrax', 'Bio-FMD Booster']),
            'dosage' => '2ml Subcutaneous',
            'next_due_date' => fake()->dateTimeBetween('now', '+6 months'),
            'administered_by' => 'Dr. '.fake()->lastName().' (District Vet)',
            'batch_number' => 'LOT-'.fake()->numerify('####-##'),
        ]);
    }

    /**
     * Indicate that the activity is a treatment.
     */
    public function treatment(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ActivityType::Treatment,
            'disease' => fake()->randomElement(['East Coast Fever (ECF)', 'Anaplasmosis', 'Mastitis', 'Tick-borne Fever']),
            'drug_administered' => fake()->randomElement(['Oxytetracycline 20%', 'Buparvaquone', 'Penicillin G']),
            'dosage' => '10ml Intramuscular',
            'amount' => fake()->numberBetween(15000, 150000),
            'next_due_date' => fake()->optional()->dateTimeBetween('now', '+1 month'),
            'administered_by' => 'Dr. '.fake()->lastName(),
        ]);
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

    /**
     * Indicate that the activity is a farm maintenance task (not linked to a specific animal).
     */
    public function farmMaintenance(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ActivityType::FarmMaintenance,
            'animal_id' => null,
            'amount' => fake()->numberBetween(20000, 350000),
            'administered_by' => fake()->name(),
            'next_due_date' => fake()->optional()->dateTimeBetween('now', '+3 months'),
            'metadata' => [
                'category' => fake()->randomElement([
                    'Fence & Paddock Repair',
                    'Kraal & Pen Cleaning',
                    'Water System & Borehole',
                    'Dip Tank & Cattle Crush',
                    'Feed & Pasture Management',
                ]),
                'location' => fake()->randomElement(['East Paddock', 'Main Kraal', 'Cattle Crush', 'Borehole Station']),
                'materials' => fake()->randomElement(['Barbed wire and treated posts', '20L acaricide concentrate', 'PVC pipe fittings', 'Cement and gravel']),
            ],
            'notes' => fake()->randomElement([
                'Repaired the cattle crush and loading ramp.',
                'Cleared waterlogged paddocks after heavy rains.',
                'Serviced the water pump and storage tank.',
                'Erected new fence line along the eastern pasture boundary.',
                'Sprayed kraals and holding pens with acaricide.',
            ]),
        ]);
    }
}
