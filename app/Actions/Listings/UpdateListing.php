<?php

namespace App\Actions\Listings;

use App\Models\Listing;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class UpdateListing
{
    public function __construct(private readonly StoreListingPhotos $storeListingPhotos) {}

    /**
     * Update the marketplace details of a listing.
     *
     * @param  array{asking_price: int|float|string, description?: string|null, messages_enabled?: bool|int|string, photos?: array<int, UploadedFile>}  $data
     */
    public function handle(Listing $listing, array $data): Listing
    {
        return DB::transaction(function () use ($listing, $data): Listing {
            $listing->update([
                'asking_price' => $data['asking_price'],
                'description' => $data['description'] ?? null,
                'messages_enabled' => (bool) ($data['messages_enabled'] ?? false),
            ]);

            $this->storeListingPhotos->handle($listing, $data['photos'] ?? []);

            return $listing;
        });
    }
}
