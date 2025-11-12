<?php

namespace App\Livewire\Settings;

use App\Models\SalarySetting;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Index extends Component
{
    #[Validate('required|integer|min:1|max:28')]
    public $period_start_date = 29;

    #[Validate('required|numeric|min:0')]
    public $daily_wage = 120000;

    #[Validate('required|numeric|min:0')]
    public $standard_hours = 8;

    #[Validate('required|numeric|min:1')]
    public $overtime_rate = 1.5;

    #[Validate('required|numeric|min:1')]
    public $sunday_multiplier = 2;

    #[Validate('required|numeric|min:0')]
    public $half_day_threshold = 6;

    public function mount()
    {
        $settings = auth()->user()->salarySetting;

        if ($settings) {
            $this->period_start_date = $settings->period_start_date;
            $this->daily_wage = $settings->daily_wage;
            $this->standard_hours = $settings->standard_hours;
            $this->overtime_rate = $settings->overtime_rate;
            $this->sunday_multiplier = $settings->sunday_multiplier;
            $this->half_day_threshold = $settings->half_day_threshold;
        }
    }

    public function save()
    {
        $this->validate();

        SalarySetting::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'period_start_date' => $this->period_start_date,
                'daily_wage' => $this->daily_wage,
                'standard_hours' => $this->standard_hours,
                'overtime_rate' => $this->overtime_rate,
                'sunday_multiplier' => $this->sunday_multiplier,
                'half_day_threshold' => $this->half_day_threshold,
            ]
        );

        session()->flash('message', 'Pengaturan berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.settings.index');
    }
}
