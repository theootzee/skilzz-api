<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['quiz_id', 'user_id', 'status', 'score', 'max_score', 'started_at', 'completed_at'])]
class QuizAttempt extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'started_at'   => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    public function getPercentageAttribute(): float
    {
        if ($this->max_score === 0) {
            return 0.0;
        }

        return round(($this->score / $this->max_score) * 100, 1);
    }

    public function getPassedAttribute(): bool
    {
        // pass_score is the minimum number of points required (not a percentage)
        return $this->score >= $this->quiz->pass_score;
    }
}
