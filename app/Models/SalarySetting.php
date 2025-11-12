<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalarySetting extends Model
{
    protected $fillable = [
        'user_id',
        'period_start_date',
        'daily_wage',
        'standard_hours',
        'overtime_rate',
        'sunday_multiplier',
        'half_day_threshold',
    ];

    protected $casts = [
        'period_start_date' => 'integer',
        'daily_wage' => 'decimal:2',
        'standard_hours' => 'decimal:2',
        'overtime_rate' => 'decimal:2',
        'sunday_multiplier' => 'decimal:2',
        'half_day_threshold' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
