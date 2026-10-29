<?php

namespace App\Actions\Animals;

use App\Enums\ActivityType;
use App\Enums\AnimalStatus;
use App\Enums\ListingStatus;
use App\Models\AnimalActivity;
use Illuminate\Support\Facades\DB;

class DeleteAnimalActivity
{
    /**
     * Remove an activity and reverse the sale state when the sale is undone.
     */
    public function handle(AnimalActivity $activity): void
    {
        DB::transaction(function () use ($activity): void {
            $animal = $activity->animal;

            if ($activity->type === ActivityType::Sale && $animal->status === AnimalStatus::Sold) {
                $animal->update(['status' => AnimalStatus::Alive]);

                if ($animal->listing?->status === ListingStatus::Sold) {
                    $animal->listing->update([
                        'status' => ListingStatus::Active,
                        'sold_at' => null,
                    ]);
                }
            }

            $activity->delete();
        });
    }
}
