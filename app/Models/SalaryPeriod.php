<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryPeriod extends Model
{
    protected $fillable = [
        'helper_id',
        'period_start',
        'period_end',
        'total_days_worked',
        'total_hours',
        'total_regular_wage',
        'total_overtime_wage',
        'total_sunday_bonus',
        'deductions',
        'net_salary',
        'payment_status',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'total_days_worked' => 'integer',
        'total_hours' => 'decimal:2',
        'total_regular_wage' => 'decimal:2',
        'total_overtime_wage' => 'decimal:2',
        'total_sunday_bonus' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function helper(): BelongsTo
    {
        return $this->belongsTo(Helper::class);
    }
}
