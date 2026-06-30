<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::button wire:click="calculateAhp" size="lg">
            Kalkulasi Bobot AHP & Konsistensi
        </x-filament::button>

        @if($ahpResults)
            @if($ahpResults['status'] === 'success')
                <div class="bg-white p-6 rounded-lg shadow ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                    <h2 class="text-xl font-bold mb-4">Hasil Kalkulasi</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        <div class="p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <span class="block text-sm text-gray-500">n (Jumlah Kriteria)</span>
                            <span class="block text-2xl font-bold">{{ $ahpResults['n'] }}</span>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <span class="block text-sm text-gray-500">Lambda Max</span>
                            <span class="block text-2xl font-bold">{{ $ahpResults['lambda_max'] }}</span>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <span class="block text-sm text-gray-500">Indeks Konsistensi (CI)</span>
                            <span class="block text-2xl font-bold">{{ $ahpResults['ci'] }}</span>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-lg dark:bg-gray-800">
                            <span class="block text-sm text-gray-500">Rasio Konsistensi (CR)</span>
                            <span class="block text-2xl font-bold {{ $ahpResults['cr'] <= 0.1 ? 'text-success-600' : 'text-danger-600' }}">
                                {{ $ahpResults['cr'] }}
                            </span>
                        </div>
                    </div>

                    @if($ahpResults['is_consistent'])
                        <div class="p-4 mb-6 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400">
                            <span class="font-medium">Konsisten!</span> Perbandingan berpasangan konsisten (CR <= 0.1).
                        </div>
                    @else
                        <div class="p-4 mb-6 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400">
                            <span class="font-medium">Tidak Konsisten!</span> Perbandingan berpasangan tidak konsisten (CR > 0.1). Harap tinjau kembali perbandingan.
                        </div>
                    @endif

                    <h3 class="text-lg font-bold mb-2">Bobot Hasil Kalkulasi</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">ID Kriteria</th>
                                    <th scope="col" class="px-6 py-3">Bobot (Prioritas)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ahpResults['weights'] as $id => $weight)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $id }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ round($weight, 6) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400">
                    {{ $ahpResults['message'] }}
                </div>
            @endif
        @endif
    </div>
</x-filament-panels::page>
