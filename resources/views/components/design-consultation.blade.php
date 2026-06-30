<?php

use Livewire\Component;
use App\Models\Criterion;
use App\Models\Consultation;
use App\Models\ConsultationResult;
use App\Models\Reservation;
use App\Services\AhpService;

new class extends Component
{
    public int $step = 1;
    public string $customer_name = '';
    public string $customer_email = '';
    public string $customer_phone = '';
    public array $selected_sub_criteria = [];
    public $results = null;
    public ?int $consultation_id = null;
    public ?int $selected_design_id = null;
    public string $reservation_date = '';
    public string $reservation_time = '';

    public function rules()
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
        ];
    }

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate();
        }
        $this->step++;
    }

    public function previousStep()
    {
        $this->step--;
    }

    public function toggleSubCriterion($subCriterionId, $criterionId)
    {
        // Each criterion can only have ONE selected sub_criterion (for matching)
        $this->selected_sub_criteria[$criterionId] = $subCriterionId;
    }

    public function calculate()
    {
        // Must have selected something
        if (empty($this->selected_sub_criteria)) {
            $this->addError('selection', 'Silakan pilih minimal satu preferensi.');
            return;
        }

        // Get array of selected sub criterion IDs
        $subCriteriaIds = array_values($this->selected_sub_criteria);

        // Calculate recommendations
        $service = new AhpService();
        $this->results = $service->getRecommendations($subCriteriaIds);

        // Save to Database
        $consultation = Consultation::create([
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'input_data' => $subCriteriaIds,
        ]);
        
        $this->consultation_id = $consultation->id;

        foreach ($this->results as $result) {
            ConsultationResult::create([
                'consultation_id' => $consultation->id,
                'nail_art_design_id' => $result['design']->id,
                'score' => $result['score'],
                'rank' => $result['rank'],
            ]);
        }

        $this->step = 3;
    }

    public function selectDesign($designId)
    {
        $this->selected_design_id = $designId;
        $this->step = 4;
    }

    public function submitReservation()
    {
        $this->validate([
            'reservation_date' => 'required|date',
            'reservation_time' => 'required',
        ], [
            'reservation_date.required' => 'Tanggal harus diisi.',
            'reservation_time.required' => 'Jam harus diisi.',
        ]);

        $time = strtotime($this->reservation_time);
        $start = strtotime('09:00');
        $end = strtotime('17:00');
        
        if ($time < $start || $time > $end) {
            $this->addError('reservation_time', 'Jam operasional kami adalah 09:00 - 17:00.');
            return;
        }

        $exists = Reservation::where('reservation_date', $this->reservation_date)
            ->where('reservation_time', $this->reservation_time)
            ->exists();

        if ($exists) {
            $this->addError('reservation_time', 'Jadwal ini sudah dipesan. Silakan pilih waktu lain.');
            return;
        }

        Reservation::create([
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'nail_art_design_id' => $this->selected_design_id,
            'consultation_id' => $this->consultation_id,
            'reservation_date' => $this->reservation_date,
            'reservation_time' => $this->reservation_time,
            'status' => 'pending',
        ]);

        $this->step = 5;
    }

    public function with()
    {
        return [
            'criteria' => Criterion::with('subCriteria')->orderBy('id')->get(),
        ];
    }
};
?>

<div class="max-w-4xl mx-auto p-8 bg-white/80 backdrop-blur-xl border border-white shadow-xl shadow-pink-200/50 rounded-3xl relative z-10">
    <!-- Progress Indicator -->
    <div class="mb-8 relative" @if($step === 5) style="display: none;" @endif>
        <div class="flex items-center justify-between mb-2">
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full {{ $step >= 1 ? 'bg-pink-600 text-white shadow-md' : 'bg-gray-200 text-gray-500' }} font-bold transition-colors">1</div>
                <span class="text-[10px] sm:text-xs font-semibold mt-2 text-gray-600">Info</span>
            </div>
            <div class="flex-1 h-1 {{ $step >= 2 ? 'bg-pink-400 shadow-[0_0_8px_rgba(236,72,153,0.5)]' : 'bg-pink-100/50' }} mx-1 sm:mx-2 rounded-full transition-all duration-300"></div>
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full {{ $step >= 2 ? 'bg-pink-600 text-white shadow-md' : 'bg-gray-200 text-gray-500' }} font-bold transition-colors">2</div>
                <span class="text-[10px] sm:text-xs font-semibold mt-2 text-gray-600">Preferensi</span>
            </div>
            <div class="flex-1 h-1 {{ $step >= 3 ? 'bg-pink-400 shadow-[0_0_8px_rgba(236,72,153,0.5)]' : 'bg-pink-100/50' }} mx-1 sm:mx-2 rounded-full transition-all duration-300"></div>
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full {{ $step >= 3 ? 'bg-pink-600 text-white shadow-md' : 'bg-gray-200 text-gray-500' }} font-bold transition-colors">3</div>
                <span class="text-[10px] sm:text-xs font-semibold mt-2 text-gray-600">Hasil</span>
            </div>
            <div class="flex-1 h-1 {{ $step >= 4 ? 'bg-pink-400 shadow-[0_0_8px_rgba(236,72,153,0.5)]' : 'bg-pink-100/50' }} mx-1 sm:mx-2 rounded-full transition-all duration-300"></div>
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 sm:w-10 sm:h-10 flex items-center justify-center rounded-full {{ $step >= 4 ? 'bg-pink-600 text-white shadow-md' : 'bg-gray-200 text-gray-500' }} font-bold transition-colors">4</div>
                <span class="text-[10px] sm:text-xs font-semibold mt-2 text-gray-600">Reservasi</span>
            </div>
        </div>
    </div>

    <!-- Step 1: Customer Info -->
    @if($step === 1)
        <div class="animate-fade-in-up">
            <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Siap untuk kuku yang memukau?</h2>
            <p class="text-gray-500 text-center mb-8">Mari kita mulai dengan informasi Anda.</p>

            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" id="name" wire:model="customer_name" class="bg-gray-50/50 border border-gray-200 rounded-2xl p-4 mt-1 block w-full text-gray-700 focus:ring-2 focus:ring-pink-500 focus:bg-white transition-all outline-none" placeholder="Yolanda lipi">
                    @error('customer_name') <span class="text-sm text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                    <input type="email" id="email" wire:model="customer_email" class="bg-gray-50/50 border border-gray-200 rounded-2xl p-4 mt-1 block w-full text-gray-700 focus:ring-2 focus:ring-pink-500 focus:bg-white transition-all outline-none" placeholder="yola@gmail.com">
                    @error('customer_email') <span class="text-sm text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                    <input type="tel" id="phone" wire:model="customer_phone" class="bg-gray-50/50 border border-gray-200 rounded-2xl p-4 mt-1 block w-full text-gray-700 focus:ring-2 focus:ring-pink-500 focus:bg-white transition-all outline-none" placeholder="08123456789">
                    @error('customer_phone') <span class="text-sm text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 text-center">
                    <button wire:click="nextStep" class="bg-pink-600 text-white rounded-full shadow-lg shadow-pink-500/30 hover:bg-pink-500 hover:scale-105 active:scale-95 transition-all px-8 py-3 text-lg font-semibold tracking-wide">
                        Lanjut ke Preferensi &rarr;
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Step 2: Preferences -->
    @if($step === 2)
        <div class="animate-fade-in-up">
            <h2 class="text-2xl font-bold mb-2 text-gray-800 text-center">Beritahu kami apa yang Anda suka</h2>
            <p class="text-gray-500 text-center mb-8">Pilih satu opsi per kategori untuk menemukan desain sempurna Anda.</p>

            @error('selection')
                <div class="mb-4 p-4 rounded-md bg-red-50 border border-red-200 text-red-600 text-sm text-center">
                    {{ $message }}
                </div>
            @enderror

            <div class="space-y-8">
                @foreach($criteria as $criterion)
                    <div class="p-2">
                        <h3 class="text-xl font-bold text-pink-500 mb-4 pl-2 drop-shadow-sm">{{ $criterion->name }}</h3>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($criterion->subCriteria as $sub)
                                @php
                                    $isSelected = isset($selected_sub_criteria[$criterion->id]) && $selected_sub_criteria[$criterion->id] === $sub->id;
                                @endphp
                                <div 
                                    wire:click="toggleSubCriterion({{ $sub->id }}, {{ $criterion->id }})"
                                    class="cursor-pointer p-5 flex items-center justify-between transition-all duration-200 rounded-2xl shadow-sm border-2 {{ $isSelected ? 'border-pink-500 bg-pink-50 ring-2 ring-pink-200' : 'bg-white border-gray-100 hover:border-pink-300' }}"
                                >
                                    <div class="flex items-center justify-between w-full">
                                        <span class="font-bold text-lg {{ $isSelected ? 'text-pink-600' : 'text-gray-600' }}">
                                            {{ $sub->name }}
                                        </span>
                                        @if($isSelected)
                                            <svg class="h-5 w-5 text-pink-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pt-8 flex justify-between items-center">
                <button wire:click="previousStep" class="bg-white text-gray-700 rounded-full shadow-md shadow-gray-200/50 hover:bg-gray-50 border border-gray-100 transition-all active:scale-95 px-6 py-2.5 font-medium">
                    &larr; Kembali
                </button>
                <button wire:click="calculate" class="bg-pink-600 text-white rounded-full shadow-lg shadow-pink-500/30 hover:bg-pink-500 hover:scale-105 active:scale-95 transition-all px-8 py-3 text-lg font-semibold tracking-wide inline-flex items-center">
                    Temukan Desain Sempurna Saya
                    <svg class="ml-2 h-5 w-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </button>
            </div>
        </div>
    @endif

    <!-- Step 3: Results -->
    @if($step === 3 && $results)
        <div class="animate-fade-in-up">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-600 mb-4">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Desain Cocok Untuk Anda</h2>
                <p class="text-gray-500 mt-2">Berikut adalah desain nail art terbaik yang disesuaikan khusus untuk Anda, {{ $customer_name }}!</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($results->take(6) as $index => $result)
                    @php $design = $result['design']; @endphp
                    <div class="relative bg-white border border-gray-100 rounded-2xl shadow-md shadow-gray-200/50 hover:shadow-lg transition-transform duration-300 hover:-translate-y-2 overflow-hidden flex flex-col h-full group p-2 pb-4">
                        
                        <!-- Rank Badge -->
                        <div class="absolute top-4 left-4 z-10 w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg shadow-md border border-white
                            {{ $index === 0 ? 'bg-gradient-to-br from-yellow-300 to-yellow-500 text-yellow-900 ring-2 ring-yellow-200' : 
                              ($index === 1 ? 'bg-gradient-to-br from-gray-200 to-gray-400 text-gray-800 ring-2 ring-gray-100' : 
                              ($index === 2 ? 'bg-gradient-to-br from-orange-300 to-orange-500 text-orange-950 ring-2 ring-orange-200' : 
                              'bg-white text-gray-800')) }}">
                            #{{ $result['rank'] }}
                        </div>

                        <!-- Image -->
                        <div class="relative h-64 w-full bg-gray-50 overflow-hidden rounded-2xl border border-gray-100 p-0">
                            @if($design->image_path)
                                <img src="{{ Storage::url($design->image_path) }}" alt="{{ $design->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="text-sm">Tidak ada gambar</span>
                                </div>
                            @endif
                            
                            <!-- Score overlay -->
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 pt-12">
                                <div class="flex justify-between items-end">
                                    <span class="text-white font-semibold text-lg">{{ $design->name }}</span>
                                    <span class="bg-pink-600/90 text-white text-xs font-bold px-2 py-1 rounded backdrop-blur-sm">
                                        Skor: {{ number_format($result['score'], 2) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-5 flex-grow flex flex-col text-center">
                            <p class="text-gray-600 text-sm line-clamp-3 mb-6 flex-grow">{{ $design->description }}</p>
                            
                            <button wire:click="selectDesign({{ $design->id }})" class="block text-center bg-white text-gray-700 rounded-xl shadow-sm hover:shadow-md hover:bg-gray-50 border border-gray-100 transition-all font-medium w-full py-3 mt-auto">
                                Pilih Desain Ini &rarr;
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-12 text-center">
                <button wire:click="$set('step', 1)" class="bg-white text-gray-700 rounded-full shadow-md shadow-gray-200/50 hover:bg-gray-50 border border-gray-100 transition-all active:scale-95 px-6 py-2.5 font-medium">
                    Mulai Ulang
                </button>
            </div>
        </div>
    @endif

    <!-- Step 4: Reservation Form -->
    @if($step === 4 && $selected_design_id)
        <div class="animate-fade-in-up">
            <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Pilih Jadwal Kedatangan</h2>
            <p class="text-gray-500 text-center mb-8">Pilih tanggal dan jam untuk layanan nail art Anda. Jam operasional: 09:00 - 17:00.</p>

            <div class="space-y-6 max-w-md mx-auto">
                <div>
                    <label for="reservation_date" class="block text-sm font-medium text-gray-700">Tanggal Reservasi</label>
                    <input type="date" id="reservation_date" wire:model="reservation_date" min="{{ date('Y-m-d') }}" class="bg-gray-50/50 border border-gray-200 rounded-2xl p-4 mt-1 block w-full text-gray-700 focus:ring-2 focus:ring-pink-500 focus:bg-white transition-all outline-none">
                    @error('reservation_date') <span class="text-sm text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="reservation_time" class="block text-sm font-medium text-gray-700">Jam Reservasi</label>
                    <input type="time" id="reservation_time" wire:model="reservation_time" min="09:00" max="17:00" class="bg-gray-50/50 border border-gray-200 rounded-2xl p-4 mt-1 block w-full text-gray-700 focus:ring-2 focus:ring-pink-500 focus:bg-white transition-all outline-none">
                    @error('reservation_time') <span class="text-sm text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="pt-8 flex justify-between items-center">
                    <button wire:click="$set('step', 3)" class="bg-white text-gray-700 rounded-full shadow-md shadow-gray-200/50 hover:bg-gray-50 border border-gray-100 transition-all active:scale-95 px-6 py-2.5 font-medium">
                        &larr; Batal
                    </button>
                    <button wire:click="submitReservation" class="bg-pink-600 text-white rounded-full shadow-lg shadow-pink-500/30 hover:bg-pink-500 hover:scale-105 active:scale-95 transition-all px-8 py-3 text-lg font-semibold tracking-wide">
                        Konfirmasi Jadwal
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Step 5: Success -->
    @if($step === 5)
        <div class="animate-fade-in-up text-center py-10">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-green-100 text-green-500 mb-6 shadow-lg shadow-green-200/50">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-3xl font-bold mb-4 text-gray-800">Reservasi Berhasil!</h2>
            <p class="text-gray-600 mb-8 max-w-md mx-auto">Terima kasih <strong>{{ $customer_name }}</strong>! Jadwal konsultasi dan pembuatan nail art Anda telah kami catat. Tim kami akan segera menyiapkan semuanya untuk kedatangan Anda.</p>
            
            <button onclick="window.location.reload()" class="bg-pink-600 text-white rounded-full shadow-lg shadow-pink-500/30 hover:bg-pink-500 hover:scale-105 transition-all px-8 py-3 font-semibold">
                Selesai
            </button>
        </div>
    @endif
    <style>
        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</div>