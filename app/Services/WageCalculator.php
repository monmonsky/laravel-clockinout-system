<?php

namespace App\Services;

use Carbon\Carbon;

class WageCalculator
{
    /**
     * Calculate wage based on hours worked
     *
     * Business Logic:
     * - Less than half_day_threshold (< 4 hours): half of daily_wage (Rp 60,000)
     * - half_day_threshold to less than standard_hours (4-8.99 hours): calculated hourly (hours × hourly_rate)
     * - Exactly standard_hours (9 hours): full daily_wage (Rp 120,000)
     * - More than standard_hours: daily_wage + (overtime_hours × overtime_rate)
     * - If Sunday: multiply entire wage by sunday_multiplier
     *
     * hourly_rate = daily_wage ÷ standard_hours
     */
    public function calculate(
        Carbon $clockIn,
        ?Carbon $clockOut = null,
        array $settings = []
    ): array {
        // Default settings
        $dailyWage = $settings['daily_wage'] ?? 120000;
        $standardHours = $settings['standard_hours'] ?? 9;
        $overtimeRate = $settings['overtime_rate'] ?? 15000;
        $sundayMultiplier = $settings['sunday_multiplier'] ?? 2;
        $halfDayThreshold = $settings['half_day_threshold'] ?? 4;

        // If no clock out, return zeros
        if (!$clockOut) {
            return [
                'total_hours' => 0,
                'is_sunday' => $clockIn->isSunday(),
                'regular_wage' => 0,
                'overtime_hours' => 0,
                'overtime_wage' => 0,
                'sunday_bonus' => 0,
                'total_wage' => 0,
            ];
        }

        // Calculate total hours
        // Use false parameter to get absolute value (unsigned difference)
        $diffInMinutes = $clockIn->diffInMinutes($clockOut, false);
        $totalHours = $diffInMinutes / 60;
        $totalHours = round($totalHours, 2);

        // Debug logging
        \Log::info('WageCalculator: Hour Calculation', [
            'clock_in' => $clockIn->toDateTimeString(),
            'clock_out' => $clockOut->toDateTimeString(),
            'diff_in_minutes' => $diffInMinutes,
            'total_hours_raw' => $diffInMinutes / 60,
            'total_hours_rounded' => $totalHours,
        ]);

        // Prevent negative hours
        if ($totalHours < 0) {
            \Log::warning('WageCalculator: Negative hours detected', [
                'total_hours' => $totalHours,
            ]);
            return [
                'total_hours' => 0,
                'is_sunday' => $clockIn->isSunday(),
                'regular_wage' => 0,
                'overtime_hours' => 0,
                'overtime_wage' => 0,
                'sunday_bonus' => 0,
                'total_wage' => 0,
            ];
        }

        // Determine if it's Sunday
        $isSunday = $clockIn->isSunday();

        // Calculate regular and overtime hours
        $overtimeHours = 0;
        $regularWage = 0;
        $overtimeWage = 0;
        $hourlyRate = $dailyWage / $standardHours;

        \Log::info('WageCalculator: Settings', [
            'daily_wage' => $dailyWage,
            'standard_hours' => $standardHours,
            'overtime_rate' => $overtimeRate,
            'hourly_rate' => $hourlyRate,
            'half_day_threshold' => $halfDayThreshold,
            'sunday_multiplier' => $sundayMultiplier,
        ]);

        if ($totalHours < $halfDayThreshold) {
            // Less than half day threshold - give half of daily wage
            $regularWage = $dailyWage / 2;
            \Log::info('WageCalculator: Less than half day (flat half wage)', [
                'total_hours' => $totalHours,
                'regular_wage' => $regularWage,
            ]);
        } elseif ($totalHours < $standardHours) {
            // Partial day (half day to standard hours) - calculate by hour
            $regularWage = $totalHours * $hourlyRate;
            \Log::info('WageCalculator: Partial day (hourly)', [
                'total_hours' => $totalHours,
                'regular_wage' => $regularWage,
            ]);
        } elseif ($totalHours == $standardHours) {
            // Full day exactly
            $regularWage = $dailyWage;
            \Log::info('WageCalculator: Full day exactly', [
                'total_hours' => $totalHours,
                'regular_wage' => $regularWage,
            ]);
        } else {
            // Full day + overtime
            $regularWage = $dailyWage;
            $overtimeHours = $totalHours - $standardHours;
            $overtimeWage = $overtimeHours * $overtimeRate;
            \Log::info('WageCalculator: Full day + overtime', [
                'total_hours' => $totalHours,
                'overtime_hours' => $overtimeHours,
                'regular_wage' => $regularWage,
                'overtime_wage' => $overtimeWage,
            ]);
        }

        // Calculate total before Sunday multiplier
        $totalWageBeforeSunday = $regularWage + $overtimeWage;
        $sundayBonus = 0;

        // Apply Sunday multiplier if applicable
        if ($isSunday) {
            $totalWage = $totalWageBeforeSunday * $sundayMultiplier;
            $sundayBonus = $totalWage - $totalWageBeforeSunday;
            $regularWage = $regularWage * $sundayMultiplier;
            $overtimeWage = $overtimeWage * $sundayMultiplier;
        } else {
            $totalWage = $totalWageBeforeSunday;
        }

        return [
            'total_hours' => round($totalHours, 2),
            'is_sunday' => $isSunday,
            'regular_wage' => round($regularWage, 2),
            'overtime_hours' => round($overtimeHours, 2),
            'overtime_wage' => round($overtimeWage, 2),
            'sunday_bonus' => round($sundayBonus, 2),
            'total_wage' => round($totalWage, 2),
        ];
    }

    /**
     * Calculate period dates based on period start date
     */
    public function calculatePeriodDates(int $periodStartDate, ?Carbon $referenceDate = null): array
    {
        $referenceDate = $referenceDate ?? Carbon::now();

        $currentMonth = $referenceDate->month;
        $currentYear = $referenceDate->year;
        $currentDay = $referenceDate->day;

        if ($currentDay >= $periodStartDate) {
            // Current period: periodStartDate of current month to (periodStartDate-1) of next month
            $periodStart = Carbon::create($currentYear, $currentMonth, $periodStartDate);
            $periodEnd = $periodStart->copy()->addMonth()->subDay();
        } else {
            // Current period: periodStartDate of previous month to (periodStartDate-1) of current month
            $periodStart = Carbon::create($currentYear, $currentMonth, $periodStartDate)->subMonth();
            $periodEnd = Carbon::create($currentYear, $currentMonth, $periodStartDate)->subDay();
        }

        return [
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
        ];
    }
}
