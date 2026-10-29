<?php

namespace Database\Seeders;

use App\Enums\ActivityType;
use App\Enums\AnimalStatus;
use App\Models\Animal;
use App\Models\AnimalActivity;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoDataSeeder extends Seeder
{
    /**
     * Seed a small marketplace and animal-record dataset for Teso farmers.
     */
    public function run(): void
    {
        $farmers = User::factory()->count(5)->create();
        $listings = collect();
        $placeholder = file_get_contents(public_path('images/animal-placeholder.svg'));

        $addPhoto = function (Listing $listing, int $sortOrder) use ($placeholder): void {
            $path = "listings/demo-{$listing->id}-{$sortOrder}.svg";

            Storage::disk('public')->put($path, $placeholder);

            ListingPhoto::factory()->for($listing)->create([
                'path' => $path,
                'sort_order' => $sortOrder,
            ]);
        };

        foreach ($farmers as $farmer) {
            $animals = Animal::factory()->count(2)->for($farmer, 'owner')->create();

            foreach ($animals as $animal) {
                AnimalActivity::factory()->for($animal)->for($farmer, 'recordedBy')->create([
                    'type' => ActivityType::Vaccination,
                    'occurred_on' => now()->subMonths(2),
                    'notes' => 'Routine vaccination recorded during a herd visit.',
                ]);

                AnimalActivity::factory()->for($animal)->for($farmer, 'recordedBy')->create([
                    'type' => ActivityType::Treatment,
                    'occurred_on' => now()->subWeeks(3),
                    'amount' => 25000,
                    'notes' => 'Treated for a mild infection after a field check.',
                ]);
            }

            $listing = Listing::factory()
                ->for($animals->first(), 'animal')
                ->create([
                    'asking_price' => 850000,
                    'description' => 'Healthy animal raised on the farm. Visit to inspect before buying.',
                ]);

            $addPhoto($listing, 0);
            $addPhoto($listing, 1);

            $listings->push($listing);
        }

        $firstListing = $listings->first();
        $commentingFarmer = $farmers->skip(2)->first();

        Message::factory()->for($firstListing)->for($commentingFarmer, 'sender')->create([
            'body' => 'Good morning. Is this animal still available, and can I visit this week?',
        ]);

        Message::factory()->for($firstListing)->for($commentingFarmer, 'sender')->read()->create([
            'body' => 'I am also interested. What is the animal age and vaccination history?',
        ]);

        $firstFarmer = $farmers->first();
        $soldAnimal = $firstFarmer->animals()->whereKeyNot($firstListing->animal_id)->first();

        AnimalActivity::factory()->sale()->for($soldAnimal)->for($firstFarmer, 'recordedBy')->create([
            'occurred_on' => now()->subWeek(),
            'notes' => 'Sold to another farmer through the marketplace.',
        ]);

        $soldAnimal->update(['status' => AnimalStatus::Sold]);

        $soldListing = Listing::factory()
            ->sold()
            ->for($soldAnimal, 'animal')
            ->create([
                'asking_price' => 780000,
                'description' => 'Sold after a successful farm visit.',
                'sold_at' => now()->subWeek(),
            ]);

        $addPhoto($soldListing, 0);
    }
}
