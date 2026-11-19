<?php

namespace App\Filament\Resources\Users;

use App\Filament\Concerns\HasModuleAccess;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Pages\ViewUser;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserResource extends Resource
{
    use HasModuleAccess;

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static \UnitEnum|string|null $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Users';

    protected static ?int $navigationSort = 1;

    protected static string $accessModule = 'system';

    /**
     * Draw attention to self-registered accounts that still need a role.
     */
    public static function getNavigationBadge(): ?string
    {
        $pending = User::where('role', User::ROLE_PENDING)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        return 'Registered users awaiting role assignment';
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Registration credentials')
                    ->description('Captured when the account was created. Passwords are stored as secure one-way hashes and are never displayed.')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Full name'),
                        TextEntry::make('email')
                            ->label('Email address')
                            ->copyable(),
                        TextEntry::make('role')
                            ->label('Access role')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => User::ROLE_LABELS[$state] ?? ucfirst($state)),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('created_at')
                            ->label('Registered at')
                            ->dateTime(),
                        TextEntry::make('email_verified_at')
                            ->label('Email verified')
                            ->dateTime()
                            ->placeholder('Not verified'),
                        TextEntry::make('last_login')
                            ->label('Last login')
                            ->placeholder('No logins recorded'),
                    ])
                    ->columns(2),

                Section::make('Access & security')
                    ->schema([
                        TextEntry::make('password_status')
                            ->label('Password')
                            ->state('Stored as a one-way hash. Use “Edit user” to set a new password.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
            'view' => ViewUser::route('/{record}'),
        ];
    }
}
