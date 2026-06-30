<?php

namespace App\Filament\Resources\NailArtDesigns\Pages;

use App\Filament\Resources\NailArtDesigns\NailArtDesignResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageNailArtDesigns extends ManageRecords
{
    protected static string $resource = NailArtDesignResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
