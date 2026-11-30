<?php

namespace App\Filament\Resources\SystemBackups;

use App\Filament\Resources\SystemBackups\Pages\CreateSystemBackup;
use App\Filament\Resources\SystemBackups\Pages\ListSystemBackups;
use App\Filament\Resources\SystemBackups\Pages\ViewSystemBackup;
use App\Filament\Resources\SystemBackups\Schemas\SystemBackupForm;
use App\Filament\Resources\SystemBackups\Tables\SystemBackupsTable;
use App\Models\SystemBackup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SystemBackupResource extends Resource
{
    protected static ?string $model = SystemBackup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedServerStack;

    protected static ?string $navigationLabel = 'System Backups';

    protected static \UnitEnum|string|null $navigationGroup = 'System Monitoring';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return SystemBackupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SystemBackupsTable::configure($table);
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
            'index' => ListSystemBackups::route('/'),
            'create' => CreateSystemBackup::route('/create'),
            'view' => ViewSystemBackup::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $failedCount = SystemBackup::where('status', 'failed')->count();
        return $failedCount > 0 ? (string) $failedCount : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }
}