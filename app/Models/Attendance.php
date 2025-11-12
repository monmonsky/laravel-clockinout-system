<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'helper_id',
        'date',
        'clock_in',
        'clock_out',
        'total_hours',
        'is_sunday',
        'daily_wage',
        'overtime_hours',
        'overtime_wage',
        'total_wage',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
        'total_hours' => 'decimal:2',
        'is_sunday' => 'boolean',
        'daily_wage' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'overtime_wage' => 'decimal:2',
        'total_wage' => 'decimal:2',
    ];

    public function helper(): BelongsTo
    {
        return $this->belongsTo(Helper::class);
    }
}
