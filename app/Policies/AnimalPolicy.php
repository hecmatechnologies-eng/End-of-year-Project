<?php

namespace App\Policies;

use App\Models\Animal;
use App\Models\User;

class AnimalPolicy
{
    /**
     * Farmers can browse their own animal records.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Animal records are private to the farmer who owns them.
     */
    public function view(User $user, Animal $animal): bool
    {
        return $this->owns($user, $animal);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Animal $animal): bool
    {
        return $this->owns($user, $animal);
    }

    public function delete(User $user, Animal $animal): bool
    {
        return $this->owns($user, $animal);
    }

    private function owns(User $user, Animal $animal): bool
    {
        return $user->id === $animal->user_id;
    }
}
