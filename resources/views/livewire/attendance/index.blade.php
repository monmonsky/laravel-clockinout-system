<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Kelola Absensi</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Lihat dan kelola absensi ART</p>
            </div>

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
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white min-w-[200px] text-center">
                            {{ $startDate->translatedFormat('F Y') }}
                        </h3>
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

            <!-- Calendar -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                <!-- Calendar Header (Days of Week) -->
                <div class="grid grid-cols-7 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)
                        <div class="py-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-300">
                            {{ $day }}
                        </div>
                    @endforeach
                </div>

                <!-- Calendar Grid -->
                <div class="grid grid-cols-7 auto-rows-fr">
                    <!-- Empty cells before first day -->
                    @for($i = 0; $i < $firstDayOfWeek; $i++)
                        <div class="min-h-[100px] p-2 border border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900"></div>
                    @endfor

                    <!-- Days of month -->
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $date = $startDate->copy()->setDay($day);
                            $dateKey = $date->format('Y-m-d');
                            $dayAttendances = $attendances->get($dateKey, collect());
                            $isSunday = $date->dayOfWeek === 0;
                            $isToday = $date->isToday();
                        @endphp
                        <div class="min-h-[120px] p-2 border border-gray-100 dark:border-gray-700 @if($isSunday) bg-red-50 dark:bg-red-900/10 @endif @if($isToday) ring-2 ring-blue-500 @endif relative group">
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-sm font-semibold @if($isSunday) text-red-600 dark:text-red-400 @else text-gray-900 dark:text-white @endif">
                                    {{ $day }}
                                </span>
                                @if($dayAttendances->count() > 0)
                                    <span class="text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-2 py-0.5 rounded-full">
                                        {{ $dayAttendances->count() }}
                                    </span>
                                @endif
                            </div>
                            <div class="space-y-1 mb-6">
                                @foreach($dayAttendances as $attendance)
                                    <div
                                        wire:click="openModal('{{ $dateKey }}', {{ $attendance->id }})"
                                        class="text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-900 dark:text-blue-200 p-1 rounded relative group/attendance cursor-pointer hover:bg-blue-100 dark:hover:bg-blue-900/50 transition">
                                        <div class="font-medium truncate">{{ $attendance->helper->name }}</div>
                                        <div class="text-gray-600 dark:text-gray-400">
                                            {{ $attendance->clock_in?->format('H:i') }} - {{ $attendance->clock_out?->format('H:i') ?? '-' }}
                                        </div>
                                        @if($attendance->total_wage > 0)
                                            <div class="font-semibold">Rp {{ number_format($attendance->total_wage, 0, ',', '.') }}</div>
                                        @endif
                                        <button
                                            wire:click.stop="deleteAttendance({{ $attendance->id }})"
                                            wire:confirm="Hapus absensi ini?"
                                            class="absolute top-0 right-0 p-1 text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/50 rounded opacity-0 group-hover/attendance:opacity-100 transition z-10">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            <!-- Add Button -->
                            <button
                                wire:click="openModal('{{ $dateKey }}')"
                                class="absolute bottom-1 left-1 right-1 py-1 text-xs bg-gray-100 dark:bg-gray-700 hover:bg-blue-100 dark:hover:bg-blue-900/30 text-gray-600 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 rounded transition opacity-0 group-hover:opacity-100">
                                + Tambah
                            </button>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session()->has('message'))
                <div class="mt-6 bg-green-50 dark:bg-green-900/20 border-l-4 border-green-400 p-4 rounded-r-xl">
                    <p class="text-sm text-green-700 dark:text-green-300">{{ session('message') }}</p>
                </div>
            @endif

            @if(session()->has('error'))
                <div class="mt-6 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-400 p-4 rounded-r-xl">
                    <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" wire:click="closeModal"></div>

                <!-- Center modal -->
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal panel -->
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white dark:bg-gray-800 px-6 pt-5 pb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                                @if($editingAttendanceId)
                                    Edit Absensi
                                @else
                                    Tambah Absensi Manual
                                @endif
                            </h3>
                            <button wire:click="closeModal" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <form wire:submit="saveAttendance">
                            <div class="space-y-4">
                                <!-- Date (Read-only) -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Tanggal
                                    </label>
                                    <input
                                        type="text"
                                        value="{{ \Carbon\Carbon::parse($modalDate)->translatedFormat('d F Y') }}"
                                        readonly
                                        class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white bg-gray-50 dark:bg-gray-900">
                                </div>

                                <!-- Helper Selection -->
                                <div>
                                    <label for="helper_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Pilih ART <span class="text-red-500">*</span>
                                    </label>
                                    <select
                                        id="helper_id"
                                        wire:model="helper_id"
                                        class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">-- Pilih ART --</option>
                                        @foreach($helpers as $helper)
                                            <option value="{{ $helper->id }}">{{ $helper->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('helper_id')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Clock In -->
                                <div>
                                    <label for="clock_in" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Jam Masuk <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="time"
                                        id="clock_in"
                                        wire:model="clock_in"
                                        class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('clock_in')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Clock Out -->
                                <div>
                                    <label for="clock_out" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Jam Keluar
                                    </label>
                                    <input
                                        type="time"
                                        id="clock_out"
                                        wire:model="clock_out"
                                        class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('clock_out')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Kosongkan jika masih bekerja</p>
                                </div>
                            </div>

                            <!-- Modal Actions -->
                            <div class="mt-6 flex justify-end gap-3">
                                <button
                                    type="button"
                                    wire:click="closeModal"
                                    class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
