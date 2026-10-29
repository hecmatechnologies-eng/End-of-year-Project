<?php

namespace App\Actions\Listings;

use App\Models\Listing;
use Illuminate\Http\UploadedFile;

class StoreListingPhotos
{
    /**
     * Store newly uploaded photos at the end of the listing's gallery.
     *
     * @param  array<int, UploadedFile>  $photos
     */
    public function handle(Listing $listing, array $photos): void
    {
        $sortOrder = (int) $listing->photos()->max('sort_order');

        foreach ($photos as $photo) {
            $path = $photo->store('listings', 'public');

            $listing->photos()->create([
                'path' => $path,
                'sort_order' => ++$sortOrder,
            ]);
        }
    }
}
