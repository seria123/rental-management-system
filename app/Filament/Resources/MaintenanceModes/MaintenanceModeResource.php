<?php

namespace App\Filament\Resources\MaintenanceModes;

use App\Filament\Resources\MaintenanceModes\Pages\CreateMaintenanceMode;
use App\Filament\Resources\MaintenanceModes\Pages\ListMaintenanceModes;
use App\Filament\Resources\MaintenanceModes\Pages\ViewMaintenanceMode;
use App\Filament\Resources\MaintenanceModes\Schemas\MaintenanceModeForm;
use App\Filament\Resources\MaintenanceModes\Tables\MaintenanceModesTable;
use App\Models\MaintenanceMode;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MaintenanceModeResource extends Resource
{
    protected static ?string $model = MaintenanceMode::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $navigationLabel = 'Maintenance Mode';

    protected static \UnitEnum|string|null $navigationGroup = 'System Monitoring';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'title';

    public static function canCreate(): bool
    {
        // Only one maintenance mode can exist at a time
        return ! MaintenanceMode::where('is_active', true)->exists();
    }

    public static function form(Schema $schema): Schema
    {
        return MaintenanceModeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MaintenanceModesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMaintenanceModes::route('/'),
            'create' => CreateMaintenanceMode::route('/create'),
            'view' => ViewMaintenanceMode::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $active = MaintenanceMode::where('is_active', true)->exists();
        return $active ? 'ACTIVE' : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }
}