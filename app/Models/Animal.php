<?php

namespace App\Models;

use App\Enums\AnimalSex;
use App\Enums\AnimalStatus;
use App\Enums\Species;
use Database\Factories\AnimalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'tag_number', 'name', 'species', 'breed', 'sex', 'date_of_birth', 'status', 'notes'])]
class Animal extends Model
{
    /** @use HasFactory<AnimalFactory> */
    use HasFactory;

    /**
     * The farmer who owns the animal.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Health, breeding and sale events recorded for the animal.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(AnimalActivity::class);
    }

    /**
     * The marketplace listing that makes the animal visible, if any.
     */
    public function listing(): HasOne
    {
        return $this->hasOne(Listing::class);
    }

    #[Scope]
    protected function alive(Builder $query): Builder
    {
        return $query->where('status', AnimalStatus::Alive->value);
    }

    /**
     * Whether the animal is still part of the active herd.
     */
    public function isAlive(): bool
    {
        return $this->status === AnimalStatus::Alive;
    }

    /**
     * The animal's age in whole months.
     */
    protected function ageInMonths(): Attribute
    {
        return Attribute::get(function (): ?int {
            if ($this->date_of_birth === null) {
                return null;
            }

            return max(0, (int) $this->date_of_birth->diffInMonths(now()));
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'species' => Species::class,
            'sex' => AnimalSex::class,
            'status' => AnimalStatus::class,
            'date_of_birth' => 'date',
        ];
    }
}
