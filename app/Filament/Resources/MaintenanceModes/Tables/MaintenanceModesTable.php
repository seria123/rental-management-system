<?php

namespace App\Filament\Resources\MaintenanceModes\Tables;

use App\Models\MaintenanceMode;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaintenanceModesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('gray'),

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->weight('medium'),

                BadgeColumn::make('status_label')
                    ->label('State')
                    ->getStateUsing(fn (MaintenanceMode $record) => $record->is_active ? 'Active' : 'Inactive')
                    ->colors([
                        'danger' => 'Active',
                        'gray' => 'Inactive',
                    ]),

                TextColumn::make('allowed_ips')
                    ->label('Allowed IPs')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('scheduled_at')
                    ->label('Scheduled')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('started_at')
                    ->label('Started')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('ended_at')
                    ->label('Ended')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('activator.name')
                    ->label('Activated By')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('deactivator.name')
                    ->label('Deactivated By')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View Details')
                    ->icon('heroicon-o-eye')
                    ->url(fn (MaintenanceMode $record) => ViewMaintenanceMode::getUrl(['record' => $record])),

                Action::make('activate')
                    ->label('Activate')
                    ->icon('heroicon-o-play-circle')
                    ->color('success')
                    ->visible(fn (MaintenanceMode $record) => ! $record->is_active)
                    ->requiresConfirmation()
                    ->action(function (MaintenanceMode $record): void {
                        $record->activate(auth()->user());
                        Notification::make()
                            ->title('Maintenance mode activated')
                            ->success()
                            ->send();
                    }),

                Action::make('deactivate')
                    ->label('Deactivate')
                    ->icon('heroicon-o-stop-circle')
                    ->color('danger')
                    ->visible(fn (MaintenanceMode $record) => $record->is_active)
                    ->requiresConfirmation()
                    ->action(function (MaintenanceMode $record): void {
                        $record->deactivate(auth()->user());
                        Notification::make()
                            ->title('Maintenance mode deactivated')
                            ->success()
                            ->send();
                    }),

                Action::make('delete')
                    ->label('Delete')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (MaintenanceMode $record) => ! $record->is_active)
                    ->action(function (MaintenanceMode $record): void {
                        $record->delete();
                        Notification::make()
                            ->title('Maintenance mode deleted')
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Delete Selected (Inactive Only)')
                        ->action(function (iterable $records): void {
                            foreach ($records as $record) {
                                if ($record instanceof MaintenanceMode && ! $record->is_active) {
                                    $record->delete();
                                }
                            }
                            Notification::make()
                                ->title('Maintenance modes deleted')
                                ->success()
                                ->send();
                        }),
                ]),
            ]);
    }
}