<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

use BackedEnum;

class AhpCalculation extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calculator';
    protected static ?string $title = 'Kalkulasi AHP';

    protected string $view = 'filament.pages.ahp-calculation';

    public $ahpResults = null;

    public function mount()
    {
        // Calculate on load if needed, or leave null
        $this->ahpResults = null;
    }

    public function calculateAhp()
    {
        $service = new \App\Services\AhpService();
        $this->ahpResults = $service->calculateCriteriaWeights();
        
        if (isset($this->ahpResults['status']) && $this->ahpResults['status'] === 'success') {
            \Filament\Notifications\Notification::make()
                ->title('AHP Berhasil Dikalkulasi')
                ->success()
                ->send();
        } else {
            \Filament\Notifications\Notification::make()
                ->title('Kalkulasi AHP Gagal')
                ->danger()
                ->send();
        }
    }
}
