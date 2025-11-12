<?php

namespace App\Livewire\Salary;

use App\Models\Helper;
use App\Models\SalaryPeriod;
use App\Models\Attendance;
use Carbon\Carbon;
use Livewire\Component;

class Index extends Component
{
    public $selectedHelper = 'all';
    public $selectedMonth;
    public $selectedYear;

    // Modal properties
    public $showDetailModal = false;
    public $detailSalaryPeriodId = null;
    public $dailyAttendances = [];

    public function mount()
    {
        $this->selectedMonth = now()->month;
        $this->selectedYear = now()->year;
    }

    public function previousMonth()
    {
        $date = Carbon::create($this->selectedYear, $this->selectedMonth, 1)->subMonth();
        $this->selectedMonth = $date->month;
        $this->selectedYear = $date->year;
    }

    public function nextMonth()
    {
        $date = Carbon::create($this->selectedYear, $this->selectedMonth, 1)->addMonth();
        $this->selectedMonth = $date->month;
        $this->selectedYear = $date->year;
    }

    public function calculateSalary($helperId)
    {
        $helper = Helper::findOrFail($helperId);

        // Get salary settings
        $settings = auth()->user()->salarySetting;
        if (!$settings) {
            session()->flash('error', 'Silakan atur pengaturan gaji terlebih dahulu.');
            return;
        }

        // Calculate period dates
        $currentDate = Carbon::create($this->selectedYear, $this->selectedMonth, 1);
        $periodStartDay = $settings->period_start_date;

        // Determine period based on start date
        if ($currentDate->day >= $periodStartDay) {
            $periodStart = $currentDate->copy()->day($periodStartDay);
            $periodEnd = $currentDate->copy()->addMonth()->day($periodStartDay - 1);
        } else {
            $periodStart = $currentDate->copy()->subMonth()->day($periodStartDay);
            $periodEnd = $currentDate->copy()->day($periodStartDay - 1);
        }

        // Get attendances for this period
        $attendances = Attendance::where('helper_id', $helperId)
            ->whereBetween('date', [$periodStart, $periodEnd])
            ->whereNotNull('clock_out')
            ->get();

        // Calculate totals
        $totalDaysWorked = $attendances->count();
        $totalHours = $attendances->sum('total_hours');
        $totalRegularWage = $attendances->sum('regular_wage');
        $totalOvertimeWage = $attendances->sum('overtime_wage');
        $totalSundayBonus = $attendances->sum('sunday_bonus');
        $totalWage = $attendances->sum('total_wage');

        // Create or update salary period
        $salaryPeriod = SalaryPeriod::updateOrCreate(
            [
                'helper_id' => $helperId,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
            ],
            [
                'total_days_worked' => $totalDaysWorked,
                'total_hours' => $totalHours,
                'total_regular_wage' => $totalRegularWage,
                'total_overtime_wage' => $totalOvertimeWage,
                'total_sunday_bonus' => $totalSundayBonus,
                'deductions' => 0,
                'net_salary' => $totalWage,
                'payment_status' => 'pending',
            ]
        );

        session()->flash('message', 'Gaji berhasil dihitung untuk ' . $helper->name);
    }

    public function markAsPaid($salaryPeriodId)
    {
        $salaryPeriod = SalaryPeriod::findOrFail($salaryPeriodId);

        // Check authorization
        if ($salaryPeriod->helper->user_id !== auth()->id()) {
            session()->flash('error', 'Tidak dapat mengubah data gaji ini.');
            return;
        }

        $salaryPeriod->update([
            'payment_status' => 'paid',
            'payment_date' => now(),
        ]);

        session()->flash('message', 'Gaji ditandai sebagai sudah dibayar.');
    }

    public function deleteSalary($salaryPeriodId)
    {
        $salaryPeriod = SalaryPeriod::findOrFail($salaryPeriodId);

        // Check authorization
        if ($salaryPeriod->helper->user_id !== auth()->id()) {
            session()->flash('error', 'Tidak dapat menghapus data gaji ini.');
            return;
        }

        // Only allow deletion if not yet paid
        if ($salaryPeriod->payment_status === 'paid') {
            session()->flash('error', 'Tidak dapat menghapus gaji yang sudah dibayar.');
            return;
        }

        $helperName = $salaryPeriod->helper->name;
        $salaryPeriod->delete();

        session()->flash('message', 'Data gaji untuk ' . $helperName . ' berhasil dihapus.');
    }

    public function showDetail($salaryPeriodId)
    {
        $salaryPeriod = SalaryPeriod::findOrFail($salaryPeriodId);

        // Check authorization
        if ($salaryPeriod->helper->user_id !== auth()->id()) {
            session()->flash('error', 'Tidak dapat melihat detail gaji ini.');
            return;
        }

        $this->detailSalaryPeriodId = $salaryPeriodId;

        // Get daily attendances for this period
        $this->dailyAttendances = Attendance::where('helper_id', $salaryPeriod->helper_id)
            ->whereBetween('date', [$salaryPeriod->period_start, $salaryPeriod->period_end])
            ->whereNotNull('clock_out')
            ->orderBy('date')
            ->get();

        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->detailSalaryPeriodId = null;
        $this->dailyAttendances = [];
    }

    public function render()
    {
        $helpers = Helper::where('user_id', auth()->id())
            ->orderBy('name')
            ->get();

        // Get current period dates
        $settings = auth()->user()->salarySetting;
        $currentDate = Carbon::create($this->selectedYear, $this->selectedMonth, 1);

        if ($settings) {
            $periodStartDay = $settings->period_start_date;

            if ($currentDate->day >= $periodStartDay) {
                $periodStart = $currentDate->copy()->day($periodStartDay);
                $periodEnd = $currentDate->copy()->addMonth()->day($periodStartDay - 1);
            } else {
                $periodStart = $currentDate->copy()->subMonth()->day($periodStartDay);
                $periodEnd = $currentDate->copy()->day($periodStartDay - 1);
            }
        } else {
            $periodStart = $currentDate->copy()->startOfMonth();
            $periodEnd = $currentDate->copy()->endOfMonth();
        }

        // Get salary periods for current period
        $query = SalaryPeriod::whereHas('helper', function($q) {
            $q->where('user_id', auth()->id());
        })
        ->where('period_start', $periodStart)
        ->where('period_end', $periodEnd)
        ->with('helper');

        if ($this->selectedHelper !== 'all') {
            $query->where('helper_id', $this->selectedHelper);
        }

        $salaryPeriods = $query->get();

        // Get helpers without calculated salary
        $helpersWithoutSalary = $helpers->filter(function($helper) use ($salaryPeriods) {
            return !$salaryPeriods->contains('helper_id', $helper->id);
        });

        return view('livewire.salary.index', [
            'helpers' => $helpers,
            'salaryPeriods' => $salaryPeriods,
            'helpersWithoutSalary' => $helpersWithoutSalary,
            'periodStart' => $periodStart,
            'periodEnd' => $periodEnd,
            'settings' => $settings,
        ]);
    }
}
