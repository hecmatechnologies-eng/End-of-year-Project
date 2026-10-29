<?php

namespace App\Actions\Listings;

use App\Models\Listing;
use App\Models\Message;
use App\Models\User;

class SendListingMessage
{
    /**
     * Add a comment to a listing's message thread.
     */
    public function handle(Listing $listing, User $sender, string $body): Message
    {
        return $listing->messages()->create([
            'sender_id' => $sender->id,
            'body' => $body,
        ]);
    }
}
