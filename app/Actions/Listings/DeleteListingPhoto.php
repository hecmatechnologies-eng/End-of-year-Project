<?php

namespace App\Actions\Listings;

use App\Models\ListingPhoto;
use Illuminate\Support\Facades\Storage;

class DeleteListingPhoto
{
    /**
     * Delete a photo record and its stored file.
     */
    public function handle(ListingPhoto $photo): void
    {
        Storage::disk('public')->delete($photo->path);

        $photo->delete();
    }
}
