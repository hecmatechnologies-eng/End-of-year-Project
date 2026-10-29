<?php

namespace App\Models;

use App\Enums\ActivityType;
use Database\Factories\AnimalActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['animal_id', 'user_id', 'type', 'occurred_on', 'amount', 'notes'])]
class AnimalActivity extends Model
{
    /** @use HasFactory<AnimalActivityFactory> */
    use HasFactory;

    /**
     * The animal the activity belongs to.
     */
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    /**
     * The user who captured the activity.
     */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ActivityType::class,
            'occurred_on' => 'date',
            'amount' => 'decimal:2',
        ];
    }
}
