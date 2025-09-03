<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'from_position',
        'to_position',
        'from_rank_id',
        'to_rank_id',
        'promotion_date',
        'approved_by',
        'status',
    ];

    protected $casts = [
        'promotion_date' => 'date',
    ];

    /**
     * Get the staff that owns the promotion.
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Get the from rank.
     */
    public function fromRank(): BelongsTo
    {
        return $this->belongsTo(Rank::class, 'from_rank_id');
    }

    /**
     * Get the to rank.
     */
    public function toRank(): BelongsTo
    {
        return $this->belongsTo(Rank::class, 'to_rank_id');
    }

    /**
     * Scope a query to only include pending promotions.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include approved promotions.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
