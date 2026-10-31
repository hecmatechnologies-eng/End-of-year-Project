<?php

namespace App\Models;

use App\Enums\ActivityType;
use Database\Factories\AnimalActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'animal_id',
    'user_id',
    'type',
    'disease',
    'drug_administered',
    'dosage',
    'occurred_on',
    'next_due_date',
    'amount',
    'administered_by',
    'batch_number',
    'notes',
    'metadata',
])]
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
     * Scope activities with an upcoming administration date within $days.
     *
     * @param  Builder<AnimalActivity>  $query
     * @return Builder<AnimalActivity>
     */
    public function scopeUpcomingDue(Builder $query, int $days = 30): Builder
    {
        return $query->whereNotNull('next_due_date')
            ->whereDate('next_due_date', '>=', now()->toDateString())
            ->whereDate('next_due_date', '<=', now()->addDays($days)->toDateString());
    }

    /**
     * Check if a booster/follow-up administration date is in the past.
     */
    public function isOverdue(): bool
    {
        return $this->next_due_date !== null && $this->next_due_date->isPast();
    }

    /**
     * Check if a booster/follow-up administration is due within $days.
     */
    public function isDueSoon(int $days = 14): bool
    {
        if ($this->next_due_date === null) {
            return false;
        }

        return ! $this->isOverdue() && $this->next_due_date->lte(now()->addDays($days));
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
            'next_due_date' => 'date',
            'amount' => 'decimal:2',
            'metadata' => 'array',
        ];
    }
}
