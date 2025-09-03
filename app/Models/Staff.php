<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'department_id',
        'cadre_id',
        'rank_id',
        'position',
        'status',
        'join_date',
        'avatar',
        'cno',
        'psn',
        'salary_scheme',
        'appointment_date',
        'last_promotion_date',
        'retirement_date',
        'years_of_service',
        'pension_status',
    ];

    protected $casts = [
        'join_date' => 'date',
        'appointment_date' => 'date',
        'last_promotion_date' => 'date',
        'retirement_date' => 'date',
        'years_of_service' => 'integer',
    ];

    /**
     * Get the department that owns the staff.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the cadre that owns the staff.
     */
    public function cadre(): BelongsTo
    {
        return $this->belongsTo(Cadre::class);
    }

    /**
     * Get the rank that owns the staff.
     */
    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    /**
     * Get the promotions for the staff.
     */
    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }

    /**
     * Get the leaves for the staff.
     */
    public function leaves(): HasMany
    {
        return $this->hasMany(Leave::class);
    }

    /**
     * Get the documents for the staff.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(StaffDocument::class);
    }

    /**
     * Scope a query to only include active staff.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include staff on leave.
     */
    public function scopeOnLeave($query)
    {
        return $query->where('status', 'on-leave');
    }

    /**
     * Scope a query to only include retired staff.
     */
    public function scopeRetired($query)
    {
        return $query->where('status', 'retired');
    }
}
