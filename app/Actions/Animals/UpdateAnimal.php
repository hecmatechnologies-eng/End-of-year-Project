<?php

namespace App\Actions\Animals;

use App\Enums\AnimalStatus;
use App\Enums\ListingStatus;
use App\Models\Animal;
use Illuminate\Support\Facades\DB;

class UpdateAnimal
{
    /**
     * Update an animal and keep its marketplace listing in step with its status.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(Animal $animal, array $data): Animal
    {
        return DB::transaction(function () use ($animal, $data): Animal {
            $animal->update($data);
            $listing = $animal->listing;

            if ($animal->status === AnimalStatus::Sold && $listing?->status === ListingStatus::Active) {
                $listing->update([
                    'status' => ListingStatus::Sold,
                    'sold_at' => now(),
                ]);
            }

            if ($animal->status === AnimalStatus::Dead && $listing?->status === ListingStatus::Active) {
                $listing->update([
                    'status' => ListingStatus::Withdrawn,
                    'sold_at' => null,
                ]);
            }

            return $animal;
        });
    }
}
