<div>
    <style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
    </style>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Success Message -->
            @if(session('success'))
            <div class="bg-green-500 dark:bg-green-600 text-white p-6 rounded-2xl shadow-xl mb-6 animate-fade-in">
                <div class="flex items-center gap-3">
                    <svg class="w-8 h-8 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <div class="font-semibold">{{ session('success') }}</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="bg-red-500 dark:bg-red-600 text-white p-6 rounded-2xl shadow-xl mb-6 animate-fade-in">
                <div class="flex items-center gap-3">
                    <svg class="w-8 h-8 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <div class="font-semibold">{{ session('error') }}</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Main Card -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-700 dark:to-indigo-700 p-6 text-white">
                <div class="text-center">
                    <h1 class="text-2xl sm:text-3xl font-bold mb-1">Absensi</h1>
                    <p class="text-blue-100 text-sm">{{ now()->translatedFormat('l, d F Y') }}</p>
                    <p class="text-3xl sm:text-4xl font-bold mt-2">{{ now()->format('H:i') }}</p>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                @if($helper)
                    <!-- Helper Info -->
                    <div class="mb-6">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                                {{ substr($helper->name, 0, 1) }}
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $helper->name }}</h2>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">{{ $helper->phone }}</p>
                            </div>
                        </div>

                        <!-- Today's Status -->
                        @if($todayAttendance && $todayAttendance->clock_in)
                            <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-2xl p-5 mb-4 border border-green-200 dark:border-green-800">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400 uppercase tracking-wider mb-1">Clock In</div>
                                        <div class="text-3xl font-bold text-green-600 dark:text-green-400">
                                            {{ $todayAttendance->clock_in->format('H:i') }}
                                        </div>
                                    </div>
                                    @if($todayAttendance->clock_out)
                                        <div>
                                            <div class="text-xs text-gray-600 dark:text-gray-400 uppercase tracking-wider mb-1">Clock Out</div>
                                            <div class="text-3xl font-bold text-blue-600 dark:text-blue-400">
                                                {{ $todayAttendance->clock_out->format('H:i') }}
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                @if($todayAttendance->clock_out)
                                    <div class="mt-4 pt-4 border-t border-green-200 dark:border-green-800 grid grid-cols-2 gap-4">
                                        <div>
                                            <div class="text-xs text-gray-600 dark:text-gray-400">Total Jam</div>
                                            <div class="text-xl font-bold text-gray-800 dark:text-white">{{ number_format($todayAttendance->total_hours, 1) }} jam</div>
                                        </div>
                                        <div>
                                            <div class="text-xs text-gray-600 dark:text-gray-400">Upah Hari Ini</div>
                                            <div class="text-xl font-bold text-gray-800 dark:text-white">Rp {{ number_format($todayAttendance->total_wage, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Month Earnings -->
                        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 dark:from-purple-700 dark:to-indigo-700 text-white rounded-2xl p-5 shadow-lg">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="text-xs uppercase tracking-wider opacity-90 mb-1">Pendapatan Bulan Ini</div>
                                    <div class="text-3xl sm:text-4xl font-bold">
                                        Rp {{ number_format($monthEarnings, 0, ',', '.') }}
                                    </div>
                                </div>
                                <svg class="w-12 h-12 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Clock In/Out Button -->
                    <div class="space-y-3">
                        @if(!$todayAttendance || !$todayAttendance->clock_in)
                            <button
                                wire:click="clockIn"
                                class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-5 rounded-2xl text-xl shadow-lg transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                                <div class="flex items-center justify-center gap-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Clock In
                                </div>
                            </button>
                        @elseif(!$todayAttendance->clock_out)
                            <button
                                wire:click="clockOut"
                                class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-5 rounded-2xl text-xl shadow-lg transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                                <div class="flex items-center justify-center gap-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Clock Out
                                </div>
                            </button>
                        @else
                            <div class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-bold py-5 rounded-2xl text-center text-lg border-2 border-dashed border-gray-300 dark:border-gray-600">
                                ✓ Absensi Hari Ini Selesai
                            </div>
                        @endif

                        <button
                            wire:click="clear"
                            class="w-full bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-semibold py-4 rounded-xl transition">
                            Keluar
                        </button>
                    </div>
                @else
                    <!-- Title for PIN Entry -->
                    <div class="text-center mb-6">
                        <p class="text-gray-600 dark:text-gray-400">Masukkan PIN 6 digit Anda</p>
                    </div>

                    <!-- PIN Display -->
                    <div class="mb-8">
                        <div class="flex justify-center gap-2 sm:gap-3">
                            @for($i = 0; $i < 6; $i++)
                                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gray-50 dark:bg-gray-700 rounded-xl flex items-center justify-center border-2 transition-all {{ $i < strlen($pin) ? 'border-blue-500 dark:border-blue-400 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-600' }}">
                                    @if($i < strlen($pin))
                                        <div class="w-3 h-3 bg-blue-500 dark:bg-blue-400 rounded-full"></div>
                                    @endif
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Number Pad -->
                    <div class="grid grid-cols-3 gap-3">
                        @foreach([1,2,3,4,5,6,7,8,9] as $digit)
                            <button
                                wire:click="addDigit({{ $digit }})"
                                class="bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 text-2xl font-bold py-5 rounded-xl shadow-sm transition-all transform active:scale-95">
                                <span class="text-gray-800 dark:text-white">{{ $digit }}</span>
                            </button>
                        @endforeach

                        <!-- Backspace -->
                        <button
                            wire:click="backspace"
                            class="bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-2xl font-bold py-5 rounded-xl shadow-sm transition-all active:scale-95">
                            ←
                        </button>

                        <!-- Zero -->
                        <button
                            wire:click="addDigit(0)"
                            class="bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 text-2xl font-bold py-5 rounded-xl shadow-sm transition-all transform active:scale-95">
                            <span class="text-gray-800 dark:text-white">0</span>
                        </button>

                        <!-- Clear -->
                        <button
                            wire:click="clear"
                            class="bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-400 text-xl font-bold py-5 rounded-xl shadow-sm transition-all active:scale-95">
                            C
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
