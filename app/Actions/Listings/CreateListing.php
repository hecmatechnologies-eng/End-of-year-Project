<?php

namespace App\Actions\Listings;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class CreateListing
{
    public function __construct(private readonly StoreListingPhotos $storeListingPhotos) {}

    /**
     * Create a marketplace listing for one of the farmer's animals.
     *
     * @param  array{animal_id: int, asking_price: int|float|string, description?: string|null, messages_enabled?: bool|int|string, photos?: array<int, UploadedFile>}  $data
     */
    public function handle(User $seller, array $data): Listing
    {
        return DB::transaction(function () use ($seller, $data): Listing {
            $animal = $seller->animals()->findOrFail($data['animal_id']);

            $listing = $animal->listing()->create([
                'asking_price' => $data['asking_price'],
                'currency' => config('tulime.currency'),
                'description' => $data['description'] ?? null,
                'messages_enabled' => (bool) ($data['messages_enabled'] ?? true),
            ]);

            $this->storeListingPhotos->handle($listing, $data['photos'] ?? []);

            return $listing;
        });
    }
}
