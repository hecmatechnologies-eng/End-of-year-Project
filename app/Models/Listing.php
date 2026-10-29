<?php

namespace App\Models;

use App\Enums\ListingStatus;
use Database\Factories\ListingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'animal_id',
    'asking_price',
    'currency',
    'description',
    'messages_enabled',
    'status',
    'sold_at',
])]
class Listing extends Model
{
    /** @use HasFactory<ListingFactory> */
    use HasFactory;

    /**
     * The animal made visible in the marketplace. Its owner is the seller.
     */
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    /**
     * The current photos of the listed animal.
     */
    public function photos(): HasMany
    {
        return $this->hasMany(ListingPhoto::class)->orderBy('sort_order');
    }

    /**
     * The messages farmers have left on the listing.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->oldest();
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('status', ListingStatus::Active->value);
    }

    /**
     * The seller who owns the listed animal.
     */
    public function isOwnedBy(User $user): bool
    {
        return $this->animal->user_id === $user->id;
    }

    /**
     * The URL of the first photo, falling back to the bundled placeholder.
     */
    protected function coverPhotoUrl(): Attribute
    {
        return Attribute::get(
            fn (): string => $this->photos->first()?->url ?? asset('images/animal-placeholder.svg'),
        );
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ListingStatus::class,
            'asking_price' => 'decimal:2',
            'messages_enabled' => 'boolean',
            'sold_at' => 'datetime',
        ];
    }
}
