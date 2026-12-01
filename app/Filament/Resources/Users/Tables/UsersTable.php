<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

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
                    ->visible(fn (User $record) => $record->id !== auth()->id() && $record->isPending())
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
                Action::make('reject')
                    ->label('Reject registration')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (User $record) => $record->id !== auth()->id() && $record->isPending())
                    ->modalHeading('Reject registration')
                    ->modalDescription(fn (User $record) => "This will deactivate {$record->name}'s account and notify them.")
                    ->requiresConfirmation()
                    ->action(function (User $record): void {
                        $record->update([
                            'status' => 'inactive',
                            'role' => User::ROLE_PENDING,
                        ]);

                        Notification::make()
                            ->title('Registration rejected')
                            ->body("{$record->name}'s account has been deactivated.")
                            ->warning()
                            ->send();

                        // Notify the user
                        \App\Models\AppNotification::create([
                            'user_id' => $record->id,
                            'title' => 'Registration not approved',
                            'message' => 'Your registration was reviewed and not approved. Please contact support if you believe this is an error.',
                            'type' => 'general',
                            'channel' => 'in_app',
                        ]);
                    }),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (User $record) => ! $record->isProtectedFromDeletion()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    Action::make('bulkAssignRole')
                        ->label('Assign role to selected')
                        ->icon('heroicon-o-identification')
                        ->color('primary')
                        ->deselectRecordsAfterCompletion()
                        ->schema([
                            Select::make('role')
                                ->label('Access role')
                                ->options(User::roleOptions())
                                ->required()
                                ->placeholder('Select a role'),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            foreach ($records as $record) {
                                if ($record->isPending()) {
                                    $record->assignRole($data['role']);
                                }
                            }
                            Notification::make()
                                ->title('Roles assigned')
                                ->body(count($records) . ' user(s) have been assigned the selected role.')
                                ->success()
                                ->send();
                        }),
                    Action::make('bulkReject')
                        ->label('Reject selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            foreach ($records as $record) {
                                if ($record->isPending()) {
                                    $record->update([
                                        'status' => 'inactive',
                                        'role' => User::ROLE_PENDING,
                                    ]);
                                }
                            }
                            Notification::make()
                                ->title('Registrations rejected')
                                ->body(count($records) . ' user(s) have been deactivated.')
                                ->warning()
                                ->send();
                        }),
                    Action::make('bulkDelete')
                        ->label('Delete selected')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Delete selected users')
                        ->modalDescription('This permanently deletes the selected users. Your own account and the last active administrator cannot be deleted.')
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $deleted = 0;
                            $skipped = 0;

                            foreach ($records as $record) {
                                if ($record->isProtectedFromDeletion()) {
                                    $skipped++;

                                    continue;
                                }

                                $record->delete();
                                $deleted++;
                            }

                            Notification::make()
                                ->title('Users deleted')
                                ->body(
                                    $deleted.' user(s) deleted.'
                                    .($skipped > 0 ? ' '.$skipped.' skipped (your own account or the last active admin).' : '')
                                )
                                ->success()
                                ->send();
                        }),
                ]),
            ]);
    }
}
