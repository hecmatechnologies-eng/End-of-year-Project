<?php

namespace App\Policies;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    /**
     * Anyone (including guests) can browse the marketplace.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Listing $listing): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Listing $listing): bool
    {
        return $listing->isOwnedBy($user);
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $listing->isOwnedBy($user);
    }

    /**
     * A farmer may comment on another farmer's active listing when messages are on.
     */
    public function message(User $user, Listing $listing): bool
    {
        return $listing->status === ListingStatus::Active
            && $listing->messages_enabled
            && ! $listing->isOwnedBy($user);
    }
}
