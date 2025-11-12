<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use Illuminate\Console\Command;

class FixNegativeAttendances extends Command
{
    protected $signature = 'attendance:fix-negative';
    protected $description = 'Delete attendance records with negative or zero wages';

    public function handle()
    {
        $this->info('Searching for attendance records with negative or zero total_wage...');

        $negativeAttendances = Attendance::where(function($query) {
            $query->where('total_wage', '<=', 0)
                  ->orWhere('total_hours', '<', 0);
        })->get();

        $count = $negativeAttendances->count();

        if ($count === 0) {
            $this->info('No problematic attendance records found.');
            return 0;
        }

        $this->warn("Found {$count} problematic attendance records:");

        foreach ($negativeAttendances as $attendance) {
            $this->line(sprintf(
                '  - ID: %d, Helper: %s, Date: %s, Hours: %.2f, Wage: %.2f',
                $attendance->id,
                $attendance->helper->name,
                $attendance->date->format('Y-m-d'),
                $attendance->total_hours,
                $attendance->total_wage
            ));
        }

        if ($this->confirm('Do you want to delete these records?', true)) {
            Attendance::where(function($query) {
                $query->where('total_wage', '<=', 0)
                      ->orWhere('total_hours', '<', 0);
            })->delete();

            $this->info("Successfully deleted {$count} problematic attendance records.");
            $this->info('Please re-enter the correct attendance data through the web interface.');
        } else {
            $this->info('Operation cancelled.');
        }

        return 0;
    }
}
