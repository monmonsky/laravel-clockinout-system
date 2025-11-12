<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Pengaturan Gaji</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Konfigurasi pengaturan perhitungan gaji ART</p>
            </div>

            <!-- Flash Message -->
            @if(session()->has('message'))
                <div class="bg-green-50 dark:bg-green-900/20 border-l-4 border-green-400 p-4 mb-6 rounded-r-xl">
                    <p class="text-sm text-green-700 dark:text-green-300">{{ session('message') }}</p>
                </div>
            @endif

            <!-- Form Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden">
                <form wire:submit="save">
                    <div class="p-6 space-y-6">
                        <!-- Period Start Date -->
                        <div>
                            <label for="period_start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tanggal Mulai Periode Gaji <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-start gap-4">
                                <input
                                    type="number"
                                    id="period_start_date"
                                    wire:model="period_start_date"
                                    min="1"
                                    max="28"
                                    class="w-32 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <div class="flex-1">
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        Tanggal dalam bulan untuk memulai periode gaji (1-28).
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">
                                        Contoh: Jika diisi 29, maka periode gaji adalah tanggal 29 bulan ini sampai 28 bulan depan.
                                    </p>
                                </div>
                            </div>
                            @error('period_start_date')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t border-gray-200 dark:border-gray-700"></div>

                        <!-- Daily Wage -->
                        <div>
                            <label for="daily_wage" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Upah per Jam (Default) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">Rp</span>
                                <input
                                    type="number"
                                    id="daily_wage"
                                    wire:model="daily_wage"
                                    min="0"
                                    step="1000"
                                    class="w-full pl-12 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Upah per jam default untuk ART baru. Setiap ART dapat memiliki upah berbeda.
                            </p>
                            @error('daily_wage')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Standard Hours -->
                        <div>
                            <label for="standard_hours" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jam Kerja Standar per Hari <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-start gap-4">
                                <input
                                    type="number"
                                    id="standard_hours"
                                    wire:model="standard_hours"
                                    min="0"
                                    step="0.5"
                                    class="w-32 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <div class="flex-1">
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        Jumlah jam kerja standar per hari. Lebih dari ini dihitung sebagai lembur.
                                    </p>
                                </div>
                            </div>
                            @error('standard_hours')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Overtime Rate -->
                        <div>
                            <label for="overtime_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tarif Lembur (Multiplier) <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-start gap-4">
                                <input
                                    type="number"
                                    id="overtime_rate"
                                    wire:model="overtime_rate"
                                    min="1"
                                    step="0.1"
                                    class="w-32 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <div class="flex-1">
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        Pengali upah untuk jam lembur. Contoh: 1.5 = upah lembur 150% dari upah normal.
                                    </p>
                                </div>
                            </div>
                            @error('overtime_rate')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sunday Multiplier -->
                        <div>
                            <label for="sunday_multiplier" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Bonus Hari Minggu (Multiplier) <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-start gap-4">
                                <input
                                    type="number"
                                    id="sunday_multiplier"
                                    wire:model="sunday_multiplier"
                                    min="1"
                                    step="0.1"
                                    class="w-32 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <div class="flex-1">
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        Pengali bonus untuk kerja di hari Minggu. Contoh: 2 = bonus 200% dari upah normal.
                                    </p>
                                </div>
                            </div>
                            @error('sunday_multiplier')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Half Day Threshold -->
                        <div>
                            <label for="half_day_threshold" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Batas Jam Setengah Hari <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-start gap-4">
                                <input
                                    type="number"
                                    id="half_day_threshold"
                                    wire:model="half_day_threshold"
                                    min="0"
                                    step="0.5"
                                    class="w-32 rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <div class="flex-1">
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        Jumlah jam minimum untuk dihitung sebagai setengah hari kerja.
                                    </p>
                                </div>
                            </div>
                            @error('half_day_threshold')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600 flex justify-end gap-3">
                        <button
                            type="submit"
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Help Section -->
            <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-400 p-4 rounded-r-xl">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800 dark:text-blue-300">Tentang Pengaturan Gaji</h3>
                        <div class="mt-2 text-sm text-blue-700 dark:text-blue-400 space-y-1">
                            <p>• Periode gaji digunakan untuk menghitung gaji bulanan berdasarkan tanggal tertentu.</p>
                            <p>• Pengaturan ini berlaku untuk semua ART, namun setiap ART dapat memiliki upah per jam yang berbeda.</p>
                            <p>• Sistem akan otomatis menghitung lembur dan bonus Minggu berdasarkan pengaturan ini.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
