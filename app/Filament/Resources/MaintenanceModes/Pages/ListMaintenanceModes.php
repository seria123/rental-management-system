<?php

namespace App\Filament\Resources\MaintenanceModes\Pages;

use App\Filament\Resources\MaintenanceModes\MaintenanceModeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMaintenanceModes extends ListRecords
{
    protected static string $resource = MaintenanceModeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
