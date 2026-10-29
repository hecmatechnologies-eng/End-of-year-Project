<?php

namespace App\Http\Controllers;

use App\Actions\Listings\DeleteListingPhoto;
use App\Models\Listing;
use App\Models\ListingPhoto;
use Illuminate\Http\RedirectResponse;

class ListingPhotoController extends Controller
{
    public function __construct(private readonly DeleteListingPhoto $deleteListingPhoto) {}

    public function destroy(Listing $listing, ListingPhoto $photo): RedirectResponse
    {
        $this->authorize('update', $listing);

        $this->deleteListingPhoto->handle($photo);

        return back()->with('status', 'Photo removed from the listing.');
    }
}
