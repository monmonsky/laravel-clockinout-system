<?php

namespace App\Livewire\Attendance;

use App\Models\Helper;
use App\Models\Attendance;
use App\Services\WageCalculator;
use Livewire\Component;
use Carbon\Carbon;

class PinLogin extends Component
{
    public $pin = '';
    public $helper = null;
    public $todayAttendance = null;
    public $showSuccess = false;
    public $successMessage = '';
    public $monthEarnings = 0;

    public function mount()
    {
        // No auto-redirect needed anymore
    }

    public function addDigit($digit)
    {
        if (strlen($this->pin) < 6) {
            $this->pin .= $digit;

            // Auto-verify when 6 digits entered
            if (strlen($this->pin) == 6) {
                $this->verifyPin();
            }
        }
    }

    public function backspace()
    {
        $this->pin = substr($this->pin, 0, -1);
    }

    public function clear()
    {
        $this->pin = '';
        $this->helper = null;
        $this->todayAttendance = null;
        $this->showSuccess = false;
    }

    public function verifyPin()
    {
        if (strlen($this->pin) != 6) {
            session()->flash('error', 'PIN harus 6 digit');
            return;
        }

        // Find helper by PIN
        $helpers = Helper::where('status', 'active')->get();
        $foundHelper = null;

        foreach ($helpers as $h) {
            if ($h->verifyPin($this->pin)) {
                $foundHelper = $h;
                break;
            }
        }

        if (!$foundHelper) {
            session()->flash('error', 'PIN tidak valid');
            $this->pin = '';
            return;
        }

        $this->helper = $foundHelper;

        // Get today's attendance
        $this->todayAttendance = Attendance::where('helper_id', $this->helper->id)
            ->whereDate('date', Carbon::today())
            ->first();

        // Calculate month earnings
        $this->calculateMonthEarnings();
    }

    public function clockIn()
    {
        if (!$this->helper) {
            session()->flash('error', 'Silakan masukkan PIN terlebih dahulu');
            return;
        }

        if ($this->todayAttendance && $this->todayAttendance->clock_in) {
            session()->flash('error', 'Anda sudah clock in hari ini');
            return;
        }

        // Create or update attendance
        $attendance = Attendance::updateOrCreate(
            [
                'helper_id' => $this->helper->id,
                'date' => Carbon::today(),
            ],
            [
                'clock_in' => Carbon::now(),
                'is_sunday' => Carbon::now()->isSunday(),
            ]
        );

        // Update the local state
        $this->todayAttendance = $attendance;

        session()->flash('success', 'Clock In berhasil pada ' . Carbon::now()->format('H:i'));
    }

    public function clockOut()
    {
        if (!$this->helper) {
            session()->flash('error', 'Silakan masukkan PIN terlebih dahulu');
            return;
        }

        if (!$this->todayAttendance || !$this->todayAttendance->clock_in) {
            session()->flash('error', 'Anda belum clock in hari ini');
            return;
        }

        if ($this->todayAttendance->clock_out) {
            session()->flash('error', 'Anda sudah clock out hari ini');
            return;
        }

        // Check minimum 4 hours worked
        $clockInTime = $this->todayAttendance->clock_in;
        $now = Carbon::now();
        $hoursWorked = $clockInTime->diffInMinutes($now) / 60;

        if ($hoursWorked < 4) {
            $remainingMinutes = ceil((4 - $hoursWorked) * 60);
            session()->flash('error', "Minimal jam kerja 4 jam. Anda baru bekerja " . number_format($hoursWorked, 1) . " jam. Silakan tunggu {$remainingMinutes} menit lagi.");
            return;
        }

        // Get salary settings
        $settings = auth()->check()
            ? optional(auth()->user()->salarySetting)->toArray()
            : [
                'daily_wage' => 120000,
                'standard_hours' => 9,
                'overtime_rate' => 15000,
                'sunday_multiplier' => 2,
                'half_day_threshold' => 4,
            ];

        // Calculate wages
        $wageCalculator = new WageCalculator();
        $calculation = $wageCalculator->calculate(
            $this->todayAttendance->clock_in,
            Carbon::now(),
            $settings
        );

        // Update attendance
        $this->todayAttendance->update([
            'clock_out' => Carbon::now(),
            'total_hours' => $calculation['total_hours'],
            'regular_wage' => $calculation['regular_wage'],
            'overtime_wage' => $calculation['overtime_wage'],
            'sunday_bonus' => $calculation['sunday_bonus'],
            'total_wage' => $calculation['total_wage'],
        ]);

        // Reload attendance to get updated data
        $this->todayAttendance = $this->todayAttendance->fresh();

        $hours = $calculation['total_hours'];
        $wage = number_format($calculation['total_wage'], 0, ',', '.');

        // Recalculate month earnings
        $this->calculateMonthEarnings();

        session()->flash('success', "Clock Out berhasil pada " . Carbon::now()->format('H:i') . " - Total jam kerja: {$hours} jam - Upah hari ini: Rp {$wage}");
    }

    private function calculateMonthEarnings()
    {
        $this->monthEarnings = Attendance::where('helper_id', $this->helper->id)
            ->whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->sum('total_wage');
    }

    public function render()
    {
        return view('livewire.attendance.pin-login')->layout('layouts.guest');
    }
}
