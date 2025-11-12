<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Hash;

class Helper extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'address',
        'photo_url',
        'pin',
        'salary_amount',
        'join_date',
        'status',
    ];

    protected $casts = [
        'join_date' => 'date',
        'salary_amount' => 'decimal:2',
    ];

    protected $hidden = [
        'pin',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function salaryPeriods(): HasMany
    {
        return $this->hasMany(SalaryPeriod::class);
    }

    public function setPinAttribute($value)
    {
        $this->attributes['pin'] = Hash::make($value);
    }

    public function verifyPin(string $pin): bool
    {
        return Hash::check($pin, $this->pin);
    }
}
