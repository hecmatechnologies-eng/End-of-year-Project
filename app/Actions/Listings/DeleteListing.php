<?php

namespace App\Actions\Listings;

use App\Models\Listing;
use App\Models\ListingPhoto;
use Illuminate\Support\Facades\DB;

class DeleteListing
{
    public function __construct(private readonly DeleteListingPhoto $deleteListingPhoto) {}

    /**
     * Delete a listing, its stored photos and its comment thread.
     */
    public function handle(Listing $listing): void
    {
        DB::transaction(function () use ($listing): void {
            foreach ($listing->photos as $photo) {
                /** @var ListingPhoto $photo */
                $this->deleteListingPhoto->handle($photo);
            }

            $listing->delete();
        });
    }
}
