<?php

namespace App\Livewire\Dashboard;

use App\Models\Helper;
use App\Models\Attendance;
use App\Services\WageCalculator;
use Livewire\Component;
use Carbon\Carbon;

class Index extends Component
{
    public function render()
    {
        $user = auth()->user();

        // Summary statistics
        $totalActiveHelpers = Helper::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        // Today's attendance
        $todayAttendances = Attendance::whereHas('helper', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereDate('date', Carbon::today())
            ->with('helper')
            ->get();

        $helpers = Helper::where('user_id', $user->id)
            ->where('status', 'active')
            ->get();

        // Calculate attendance status
        $presentToday = $todayAttendances->where('clock_in', '!=', null)->count();
        $absentToday = $totalActiveHelpers - $presentToday;

        // Current period expenses
        $wageCalculator = new WageCalculator();
        $periodDates = $wageCalculator->calculatePeriodDates(
            $user->salarySetting?->period_start_date ?? 29
        );

        $currentPeriodExpenses = Attendance::whereHas('helper', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->whereBetween('date', [
                $periodDates['period_start'],
                $periodDates['period_end']
            ])
            ->sum('total_wage');

        return view('livewire.dashboard.index', [
            'totalActiveHelpers' => $totalActiveHelpers,
            'presentToday' => $presentToday,
            'absentToday' => $absentToday,
            'currentPeriodExpenses' => $currentPeriodExpenses,
            'todayAttendances' => $todayAttendances,
            'helpers' => $helpers,
            'periodStart' => $periodDates['period_start'],
            'periodEnd' => $periodDates['period_end'],
        ]);
    }
}
