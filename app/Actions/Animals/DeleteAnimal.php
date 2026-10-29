<?php

namespace App\Actions\Animals;

use App\Actions\Listings\DeleteListing;
use App\Models\Animal;
use Illuminate\Support\Facades\DB;

class DeleteAnimal
{
    public function __construct(private readonly DeleteListing $deleteListing) {}

    /**
     * Delete an animal together with its listing, photos and activity history.
     */
    public function handle(Animal $animal): void
    {
        DB::transaction(function () use ($animal): void {
            if ($animal->listing !== null) {
                $this->deleteListing->handle($animal->listing);
            }

            $animal->delete();
        });
    }
}
