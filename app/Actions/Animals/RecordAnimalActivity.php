<?php

namespace App\Actions\Animals;

use App\Enums\ActivityType;
use App\Enums\AnimalStatus;
use App\Enums\ListingStatus;
use App\Models\Animal;
use App\Models\AnimalActivity;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RecordAnimalActivity
{
    /**
     * Record a lifetime activity and apply any status changes it implies.
     *
     * @param  array{type: string, occurred_on: string, amount?: int|float|string|null, notes?: string|null}  $data
     */
    public function handle(Animal $animal, array $data, User $recordedBy): AnimalActivity
    {
        return DB::transaction(function () use ($animal, $data, $recordedBy): AnimalActivity {
            $type = ActivityType::from($data['type']);

            $activity = $animal->activities()->create([
                'user_id' => $recordedBy->id,
                'type' => $type,
                'occurred_on' => $data['occurred_on'],
                'amount' => $data['amount'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            if ($type === ActivityType::Sale) {
                $animal->update(['status' => AnimalStatus::Sold]);

                $animal->listing?->update([
                    'status' => ListingStatus::Sold,
                    'sold_at' => $data['occurred_on'],
                ]);
            }

            return $activity;
        });
    }
}
