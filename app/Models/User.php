<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'farm_name', 'district', 'village', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get a user-friendly farm name for display, falling back to farmer's name.
     */
    public function getDisplayFarmNameAttribute(): string
    {
        return $this->farm_name ?: ($this->name."'s Farm");
    }

    /**
     * The animals owned by the farmer.
     */
    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    /**
     * The farm activities captured by the farmer.
     */
    public function animalActivities(): HasMany
    {
        return $this->hasMany(AnimalActivity::class);
    }

    /**
     * The marketplace listings for the farmer's animals.
     */
    public function listings(): HasManyThrough
    {
        return $this->hasManyThrough(Listing::class, Animal::class);
    }

    /**
     * The messages the farmer has sent on listings.
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Count unread comments left on this farmer's listings.
     */
    public function unreadMessagesCount(): int
    {
        return Message::query()
            ->whereNull('read_at')
            ->whereHas('listing.animal', fn (Builder $query) => $query->where('user_id', $this->id))
            ->count();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
