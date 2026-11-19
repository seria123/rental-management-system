<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable()
                    ->copyable(),
                BadgeColumn::make('role')
                    ->label('Access role')
                    ->formatStateUsing(fn (string $state) => User::ROLE_LABELS[$state] ?? ucfirst($state))
                    ->searchable()
                    ->colors([
                        'primary' => User::ROLE_ADMIN,
                        'success' => User::ROLE_OWNER,
                        'info' => User::ROLE_AGENT,
                        'warning' => User::ROLE_CARETAKER,
                        'gray' => User::ROLE_TENANT,
                        'secondary' => User::ROLE_PROPERTY_MANAGER,
                        'danger' => User::ROLE_DEVELOPER,
                    ]),
                BadgeColumn::make('status')
                    ->searchable()
                    ->colors([
                        'success' => 'active',
                        'danger' => 'inactive',
                    ]),
                TextColumn::make('created_at')
                    ->label('Registered')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('email_verified_at')
                    ->label('Email Verified')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Access role')
                    ->options(User::ROLE_LABELS),
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
            ])
            ->recordActions([
                Action::make('assignRole')
                    ->label('Assign role')
                    ->icon('heroicon-o-identification')
                    ->color('primary')
                    ->visible(fn (User $record) => $record->id !== auth()->id())
                    ->modalHeading('Assign access role')
                    ->modalDescription(fn (User $record) => "Assign a role to {$record->name} ({$record->email}). The user is notified and can sign in to the matching workspace immediately.")
                    ->schema([
                        Select::make('role')
                            ->label('Access role')
                            ->options(User::roleOptions())
                            ->required()
                            ->placeholder('Select a role'),
                    ])
                    ->fillForm(fn (User $record) => [
                        'role' => $record->isPending() ? null : $record->role,
                    ])
                    ->action(function (User $record, array $data): void {
                        $record->assignRole($data['role']);

                        Notification::make()
                            ->title('Role assigned')
                            ->body("{$record->name} can now access the {$record->roleLabel()} workspace.")
                            ->success()
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
