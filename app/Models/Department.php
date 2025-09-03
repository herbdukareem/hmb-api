<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'head',
        'staff_count',
    ];

    protected $casts = [
        'staff_count' => 'integer',
    ];

    /**
     * Get the cadres for the department.
     */
    public function cadres(): HasMany
    {
        return $this->hasMany(Cadre::class);
    }

    /**
     * Get the staff for the department.
     */
    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }
}
