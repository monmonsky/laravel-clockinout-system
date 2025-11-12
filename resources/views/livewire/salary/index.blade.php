<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Kelola Gaji</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Hitung dan kelola gaji ART</p>
            </div>

            @if(!$settings)
                <!-- Warning: No Settings -->
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border-l-4 border-yellow-400 p-4 mb-6 rounded-r-xl">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700 dark:text-yellow-300">
                                Pengaturan gaji belum dikonfigurasi.
                                <a href="{{ route('settings.index') }}" class="font-medium underline hover:text-yellow-600">
                                    Atur sekarang
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Flash Messages -->
            @if(session()->has('message'))
                <div class="bg-green-50 dark:bg-green-900/20 border-l-4 border-green-400 p-4 mb-6 rounded-r-xl">
                    <p class="text-sm text-green-700 dark:text-green-300">{{ session('message') }}</p>
                </div>
            @endif

            @if(session()->has('error'))
                <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-400 p-4 mb-6 rounded-r-xl">
                    <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 mb-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <!-- Month Navigation -->
                    <div class="flex items-center gap-4">
                        <button
                            wire:click="previousMonth"
                            class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <div class="text-center min-w-[250px]">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                                {{ \Carbon\Carbon::create($selectedYear, $selectedMonth, 1)->translatedFormat('F Y') }}
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Periode: {{ $periodStart->format('d M Y') }} - {{ $periodEnd->format('d M Y') }}
                            </p>
                        </div>
                        <button
                            wire:click="nextMonth"
                            class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>

                    <!-- Helper Filter -->
                    <div>
                        <select
                            wire:model.live="selectedHelper"
                            class="rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="all">Semua ART</option>
                            @foreach($helpers as $helper)
                                <option value="{{ $helper->id }}">{{ $helper->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Calculated Salaries -->
            @if($salaryPeriods->count() > 0)
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden mb-6">
                    <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Gaji yang Dihitung</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama ART</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Hari Kerja</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total Jam</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Upah Regular</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Lembur</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Bonus Minggu</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total Gaji</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($salaryPeriods as $period)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <button
                                                wire:click="showDetail({{ $period->id }})"
                                                class="text-sm font-medium text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 hover:underline">
                                                {{ $period->helper->name }}
                                            </button>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            {{ $period->total_days_worked }} hari
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            {{ number_format($period->total_hours, 1) }} jam
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            Rp {{ number_format($period->total_regular_wage, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            Rp {{ number_format($period->total_overtime_wage, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            Rp {{ number_format($period->total_sunday_bonus, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                                            Rp {{ number_format($period->net_salary, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($period->payment_status === 'paid')
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                    Sudah Dibayar
                                                </span>
                                            @else
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                                    Belum Dibayar
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if($period->payment_status === 'pending')
                                                <div class="flex items-center gap-3">
                                                    <button
                                                        wire:click="markAsPaid({{ $period->id }})"
                                                        wire:confirm="Tandai sebagai sudah dibayar?"
                                                        class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                                        Tandai Dibayar
                                                    </button>
                                                    <button
                                                        wire:click="deleteSalary({{ $period->id }})"
                                                        wire:confirm="Hapus data gaji ini? Data tidak dapat dikembalikan."
                                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                        Hapus
                                                    </button>
                                                </div>
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Helpers Without Calculated Salary -->
            @if($helpersWithoutSalary->count() > 0 && $settings)
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">ART Belum Dihitung</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Klik "Hitung Gaji" untuk menghitung gaji periode ini</p>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($helpersWithoutSalary as $helper)
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4 flex justify-between items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $helper->name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $helper->phone }}</div>
                                    </div>
                                    <button
                                        wire:click="calculateSalary({{ $helper->id }})"
                                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition">
                                        Hitung Gaji
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if($salaryPeriods->count() === 0 && $helpersWithoutSalary->count() === 0)
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="mt-3 text-gray-500 dark:text-gray-400">Belum ada data gaji untuk periode ini</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Detail Modal -->
    @if($showDetailModal && $detailSalaryPeriodId)
        @php
            $salaryPeriod = \App\Models\SalaryPeriod::find($detailSalaryPeriodId);
        @endphp
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 dark:bg-gray-900 dark:bg-opacity-75 transition-opacity" wire:click="closeDetailModal"></div>

                <!-- Modal panel -->
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-2xl font-bold text-white">Detail Gaji - {{ $salaryPeriod->helper->name }}</h3>
                                <p class="mt-1 text-sm text-blue-100">
                                    Periode: {{ $salaryPeriod->period_start->format('d M Y') }} - {{ $salaryPeriod->period_end->format('d M Y') }}
                                </p>
                            </div>
                            <button wire:click="closeDetailModal" class="text-white hover:text-gray-200">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Summary Cards -->
                    <div class="grid grid-cols-4 gap-4 p-6 bg-gray-50 dark:bg-gray-700">
                        <div class="bg-white dark:bg-gray-800 rounded-xl p-4">
                            <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">Hari Kerja</div>
                            <div class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $salaryPeriod->total_days_worked }}</div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl p-4">
                            <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Jam</div>
                            <div class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($salaryPeriod->total_hours, 1) }}</div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl p-4">
                            <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">Upah Regular</div>
                            <div class="mt-1 text-lg font-bold text-gray-900 dark:text-white">Rp {{ number_format($salaryPeriod->total_regular_wage, 0, ',', '.') }}</div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl p-4">
                            <div class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Gaji</div>
                            <div class="mt-1 text-lg font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($salaryPeriod->net_salary, 0, ',', '.') }}</div>
                        </div>
                    </div>

                    <!-- Daily Details Table -->
                    <div class="px-6 py-4 max-h-96 overflow-y-auto">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Detail Per Hari</h4>
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jam Masuk</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jam Keluar</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total Jam</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Upah Regular</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Lembur (Jam)</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Upah Lembur</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Bonus Minggu</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($dailyAttendances as $attendance)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                                            <div class="text-gray-900 dark:text-white font-medium">{{ $attendance->date->format('d M Y') }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $attendance->date->translatedFormat('l') }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            {{ $attendance->clock_in->format('H:i') }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            {{ $attendance->clock_out ? $attendance->clock_out->format('H:i') : '-' }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            {{ number_format($attendance->total_hours, 1) }} jam
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            Rp {{ number_format($attendance->regular_wage, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            @php
                                                $overtimeHours = max(0, $attendance->total_hours - 9);
                                            @endphp
                                            {{ $overtimeHours > 0 ? number_format($overtimeHours, 1) : '-' }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            @if($attendance->overtime_wage > 0)
                                                Rp {{ number_format($attendance->overtime_wage, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 dark:text-gray-300">
                                            @if($attendance->sunday_bonus > 0)
                                                Rp {{ number_format($attendance->sunday_bonus, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                                            Rp {{ number_format($attendance->total_wage, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer -->
                    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 flex justify-end">
                        <button
                            wire:click="closeDetailModal"
                            class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
