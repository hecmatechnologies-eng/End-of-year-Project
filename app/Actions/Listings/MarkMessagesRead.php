<?php

namespace App\Actions\Listings;

use App\Models\Listing;
use App\Models\User;

class MarkMessagesRead
{
    /**
     * Mark every comment from other farmers as read by the listing owner.
     */
    public function handle(Listing $listing, User $owner): int
    {
        return $listing->messages()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $owner->id)
            ->update(['read_at' => now()]);
    }
}
