<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradeReview extends Model
{
    protected $fillable = ['submission_id', 'user_id', 'reason', 'status'];

    /**
     * The submission this review is for.
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    /**
     * The student who requested the review.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the review is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if the review is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
