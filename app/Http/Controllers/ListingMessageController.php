<?php

namespace App\Http\Controllers;

use App\Actions\Listings\SendListingMessage;
use App\Http\Requests\MessageRequest;
use App\Models\Listing;
use Illuminate\Http\RedirectResponse;

class ListingMessageController extends Controller
{
    public function __construct(private readonly SendListingMessage $sendListingMessage) {}

    /**
     * Leave a comment on another farmer's listing.
     */
    public function store(MessageRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('message', $listing);

        $this->sendListingMessage->handle($listing, $request->user(), $request->validated()['body']);

        return back()->with('status', 'Your comment was added to the listing.');
    }
}
