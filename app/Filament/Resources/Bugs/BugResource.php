<?php

namespace App\Filament\Resources\Bugs;

use App\Filament\Resources\Bugs\Pages\CreateBug;
use App\Filament\Resources\Bugs\Pages\EditBug;
use App\Filament\Resources\Bugs\Pages\ListBugs;
use App\Filament\Resources\Bugs\Pages\ViewBug;
use App\Filament\Resources\Bugs\Schemas\BugForm;
use App\Filament\Resources\Bugs\Tables\BugsTable;
use App\Models\Bug;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BugResource extends Resource
{
    protected static ?string $model = Bug::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBugAnt;

    protected static ?string $navigationLabel = 'Bug Reports';

    protected static \UnitEnum|string|null $navigationGroup = 'System Monitoring';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return BugForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BugsTable::configure($table);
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
            'index' => ListBugs::route('/'),
            'create' => CreateBug::route('/create'),
            'view' => ViewBug::route('/{record}'),
            'edit' => EditBug::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $openBugs = Bug::whereIn('status', ['open', 'in_progress', 'testing'])->count();
        return $openBugs > 0 ? (string) $openBugs : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }
}