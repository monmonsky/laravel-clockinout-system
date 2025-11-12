<?php

namespace App\Livewire\Attendance;

use App\Models\Helper;
use App\Models\Attendance;
use App\Services\WageCalculator;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Index extends Component
{
    public $currentMonth;
    public $currentYear;
    public $selectedHelper = 'all';

    // Modal properties
    public $showModal = false;
    public $modalDate;
    public $editingAttendanceId = null;

    #[Validate('required|exists:helpers,id')]
    public $helper_id;

    #[Validate('required|date_format:H:i')]
    public $clock_in;

    #[Validate('required|date_format:H:i|after:clock_in')]
    public $clock_out;

    public function mount()
    {
        $this->currentMonth = now()->month;
        $this->currentYear = now()->year;
    }

    public function previousMonth()
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1)->subMonth();
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
    }

    public function nextMonth()
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1)->addMonth();
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
    }

    public function openModal($date, $attendanceId = null)
    {
        $this->modalDate = $date;
        $this->editingAttendanceId = $attendanceId;

        if ($attendanceId) {
            // Edit mode
            $attendance = Attendance::findOrFail($attendanceId);

            // Check authorization
            if ($attendance->helper->user_id !== auth()->id()) {
                session()->flash('error', 'Tidak dapat mengedit absensi ini.');
                return;
            }

            $this->helper_id = $attendance->helper_id;
            $this->clock_in = $attendance->clock_in->format('H:i');
            $this->clock_out = $attendance->clock_out ? $attendance->clock_out->format('H:i') : '17:00';
        } else {
            // Create mode
            $this->helper_id = '';
            $this->clock_in = '08:00';
            $this->clock_out = '17:00';
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['helper_id', 'clock_in', 'clock_out', 'modalDate', 'editingAttendanceId']);
    }

    public function saveAttendance()
    {
        $this->validate();

        $helper = Helper::findOrFail($this->helper_id);

        // Check if helper belongs to current user
        if ($helper->user_id !== auth()->id()) {
            session()->flash('error', 'ART tidak ditemukan.');
            return;
        }

        // Parse date with explicit format to avoid ambiguity
        $date = Carbon::createFromFormat('Y-m-d', $this->modalDate);
        $clockIn = Carbon::createFromFormat('Y-m-d H:i', $this->modalDate . ' ' . $this->clock_in);
        $clockOut = Carbon::createFromFormat('Y-m-d H:i', $this->modalDate . ' ' . $this->clock_out);

        // Debug logging
        \Log::info('Date Parsing Debug', [
            'modalDate' => $this->modalDate,
            'clock_in_input' => $this->clock_in,
            'clock_out_input' => $this->clock_out,
            'date_parsed' => $date->toDateTimeString(),
            'clockIn_parsed' => $clockIn->toDateTimeString(),
            'clockOut_parsed' => $clockOut->toDateTimeString(),
        ]);

        // Validate clock_out is after clock_in
        if ($clockOut->lte($clockIn)) {
            session()->flash('error', 'Jam keluar harus lebih besar dari jam masuk.');
            return;
        }

        // Get salary settings
        $settings = auth()->user()->salarySetting;

        if (!$settings) {
            session()->flash('error', 'Pengaturan gaji belum dikonfigurasi. Silakan atur terlebih dahulu.');
            return;
        }

        $dailyWage = $helper->salary_amount ?? $settings->daily_wage;

        // Ensure daily wage is not zero
        if ($dailyWage <= 0) {
            session()->flash('error', 'Upah harian tidak boleh 0. Silakan atur upah ART atau upah default di pengaturan.');
            return;
        }

        if ($settings->standard_hours <= 0) {
            session()->flash('error', 'Jam kerja standar tidak boleh 0. Silakan atur di pengaturan.');
            return;
        }

        $settingsArray = [
            'daily_wage' => $dailyWage,
            'standard_hours' => $settings->standard_hours,
            'overtime_rate' => $settings->overtime_rate,  // Already the actual rate, not a multiplier
            'sunday_multiplier' => $settings->sunday_multiplier,
            'half_day_threshold' => $settings->half_day_threshold,
        ];

        // Debug logging
        \Log::info('Attendance Save Debug', [
            'helper_id' => $this->helper_id,
            'helper_salary_amount' => $helper->salary_amount,
            'date' => $date,
            'clock_in' => $clockIn,
            'clock_out' => $clockOut,
            'settings' => $settingsArray,
        ]);

        // Calculate wages
        $wageCalculator = new WageCalculator();
        $wages = $wageCalculator->calculate(
            $clockIn,
            $clockOut,
            $settingsArray
        );

        // Debug wages result
        \Log::info('Wages Calculated', $wages);

        // Create or update attendance
        Attendance::updateOrCreate(
            [
                'helper_id' => $this->helper_id,
                'date' => $date,
            ],
            [
                'clock_in' => $clockIn,
                'clock_out' => $clockOut,
                'total_hours' => $wages['total_hours'],
                'regular_wage' => $wages['regular_wage'],
                'overtime_wage' => $wages['overtime_wage'],
                'sunday_bonus' => $wages['sunday_bonus'],
                'total_wage' => $wages['total_wage'],
            ]
        );

        session()->flash('message', 'Absensi berhasil disimpan.');
        $this->closeModal();
    }

    public function deleteAttendance($attendanceId)
    {
        $attendance = Attendance::findOrFail($attendanceId);

        // Check authorization
        if ($attendance->helper->user_id !== auth()->id()) {
            session()->flash('error', 'Tidak dapat menghapus absensi ini.');
            return;
        }

        $attendance->delete();
        session()->flash('message', 'Absensi berhasil dihapus.');
    }

    public function render()
    {
        $helpers = Helper::where('user_id', auth()->id())
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        // Get calendar data
        $startDate = Carbon::create($this->currentYear, $this->currentMonth, 1);
        $endDate = $startDate->copy()->endOfMonth();

        // Get first day of month (0 = Sunday, 6 = Saturday)
        $firstDayOfWeek = $startDate->dayOfWeek;

        // Get days in month
        $daysInMonth = $startDate->daysInMonth;

        // Get attendances for the month
        $query = Attendance::whereHas('helper', function($q) {
            $q->where('user_id', auth()->id());
        })
        ->whereBetween('date', [$startDate, $endDate])
        ->with('helper');

        if ($this->selectedHelper !== 'all') {
            $query->where('helper_id', $this->selectedHelper);
        }

        $attendances = $query->get()->groupBy(function($attendance) {
            return $attendance->date->format('Y-m-d');
        });

        return view('livewire.attendance.index', [
            'helpers' => $helpers,
            'startDate' => $startDate,
            'firstDayOfWeek' => $firstDayOfWeek,
            'daysInMonth' => $daysInMonth,
            'attendances' => $attendances,
        ]);
    }
}
