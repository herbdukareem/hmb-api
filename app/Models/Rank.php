<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rank extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'cadre_id',
        'level',
        'salary_grade',
    ];

    protected $casts = [
        'level' => 'integer',
    ];

    /**
     * Get the cadre that owns the rank.
     */
    public function cadre(): BelongsTo
    {
        return $this->belongsTo(Cadre::class);
    }

    /**
     * Get the staff for the rank.
     */
    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }

    /**
     * Get the promotions from this rank.
     */
    public function promotionsFrom(): HasMany
    {
        return $this->hasMany(Promotion::class, 'from_rank_id');
    }

    /**
     * Get the promotions to this rank.
     */
    public function promotionsTo(): HasMany
    {
        return $this->hasMany(Promotion::class, 'to_rank_id');
    }
}
