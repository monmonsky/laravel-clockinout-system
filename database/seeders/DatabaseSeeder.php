<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Helper;
use App\Models\Attendance;
use App\Models\SalarySetting;
use App\Services\WageCalculator;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create owner user
        $owner = User::create([
            'name' => 'Owner',
            'email' => 'owner@test.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
        ]);

        // Create default salary settings
        SalarySetting::create([
            'user_id' => $owner->id,
            'period_start_date' => 29,
            'daily_wage' => 120000,
            'standard_hours' => 9,
            'overtime_rate' => 15000,
            'sunday_multiplier' => 2,
            'half_day_threshold' => 4,
        ]);

        // Create 3 helpers with PINs
        $helpers = [
            [
                'name' => 'Siti Aminah',
                'pin' => '111111',
                'phone' => '081234567891',
            ],
            [
                'name' => 'Dewi Lestari',
                'pin' => '222222',
                'phone' => '081234567892',
            ],
            [
                'name' => 'Nur Hasanah',
                'pin' => '333333',
                'phone' => '081234567893',
            ],
        ];

        $wageCalculator = new WageCalculator();
        $settings = [
            'daily_wage' => 120000,
            'standard_hours' => 9,
            'overtime_rate' => 15000,
            'sunday_multiplier' => 2,
            'half_day_threshold' => 4,
        ];

        foreach ($helpers as $helperData) {
            $helper = Helper::create([
                'user_id' => $owner->id,
                'name' => $helperData['name'],
                'pin' => $helperData['pin'],
                'phone' => $helperData['phone'],
                'address' => 'Jakarta, Indonesia',
                'salary_amount' => 120000,
                'join_date' => Carbon::now()->subDays(60),
                'status' => 'active',
            ]);

            // Create 30 days of random attendance data
            for ($i = 0; $i < 30; $i++) {
                $date = Carbon::now()->subDays($i);

                // Skip some days randomly (70% attendance rate)
                if (rand(1, 10) > 7) {
                    continue;
                }

                // Random clock in time (7-9 AM)
                $clockIn = $date->copy()->setTime(rand(7, 9), rand(0, 59));

                // Random work duration (4-12 hours)
                $workHours = rand(4, 12);
                $clockOut = $clockIn->copy()->addHours($workHours)->addMinutes(rand(0, 59));

                // Calculate wages using WageCalculator
                $calculation = $wageCalculator->calculate($clockIn, $clockOut, $settings);

                Attendance::create([
                    'helper_id' => $helper->id,
                    'date' => $date->format('Y-m-d'),
                    'clock_in' => $clockIn,
                    'clock_out' => $clockOut,
                    'total_hours' => $calculation['total_hours'],
                    'is_sunday' => $calculation['is_sunday'],
                    'daily_wage' => $calculation['daily_wage'],
                    'overtime_hours' => $calculation['overtime_hours'],
                    'overtime_wage' => $calculation['overtime_wage'],
                    'total_wage' => $calculation['total_wage'],
                ]);
            }
        }

        $this->command->info('Seeded successfully!');
        $this->command->info('Owner: owner@test.com / password');
        $this->command->info('Helper PINs: 111111, 222222, 333333');
    }
}
