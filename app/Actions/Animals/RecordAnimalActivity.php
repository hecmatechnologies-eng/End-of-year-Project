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
     * @param  array<string, mixed>  $data
     */
    public function handle(?Animal $animal, array $data, User $recordedBy): AnimalActivity
    {
        return DB::transaction(function () use ($animal, $data, $recordedBy): AnimalActivity {
            $type = ActivityType::from($data['type']);

            $attributes = [
                'animal_id' => $animal?->id,
                'user_id' => $recordedBy->id,
                'type' => $type,
                'disease' => $data['disease'] ?? null,
                'drug_administered' => $data['drug_administered'] ?? null,
                'dosage' => $data['dosage'] ?? null,
                'occurred_on' => $data['occurred_on'],
                'next_due_date' => $data['next_due_date'] ?? null,
                'amount' => $data['amount'] ?? null,
                'administered_by' => $data['administered_by'] ?? null,
                'batch_number' => $data['batch_number'] ?? null,
                'notes' => $data['notes'] ?? null,
                'metadata' => $data['metadata'] ?? null,
            ];

            $activity = $animal instanceof Animal
                ? $animal->activities()->create($attributes)
                : AnimalActivity::create($attributes);

            if ($animal instanceof Animal && $type === ActivityType::Sale) {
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
