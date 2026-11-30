<?php

namespace App\Filament\Resources\Bugs\Tables;

use App\Models\Bug;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BugsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->limit(50)
                    ->weight('medium'),

                BadgeColumn::make('severity')
                    ->label('Severity')
                    ->colors([
                        'danger' => ['critical', 'high'],
                        'warning' => 'medium',
                        'info' => 'low',
                    ])
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->searchable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'danger' => ['open', 'rejected'],
                        'warning' => 'in_progress',
                        'info' => 'testing',
                        'success' => ['resolved', 'closed'],
                    ])
                    ->formatStateUsing(fn (string $state) => ucwords(str_replace('_', ' ', $state)))
                    ->searchable(),

                BadgeColumn::make('category')
                    ->label('Category')
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->colors([
                        'primary' => 'ui',
                        'gray' => 'backend',
                        'info' => 'api',
                        'warning' => 'database',
                        'danger' => 'security',
                        'success' => 'performance',
                    ])
                    ->searchable(),

                TextColumn::make('reporter.name')
                    ->label('Reported By')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('assignee.name')
                    ->label('Assigned To')
                    ->searchable()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('Unassigned'),

                TextColumn::make('environment')
                    ->label('Environment')
                    ->badge()
                    ->color('gray')
                    ->toggleable(),

                TextColumn::make('version')
                    ->label('Version')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('resolved_at')
                    ->label('Resolved')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->since(),
            ])
            ->filters([
                SelectFilter::make('severity')
                    ->options([
                        'critical' => 'Critical',
                        'high' => 'High',
                        'medium' => 'Medium',
                        'low' => 'Low',
                    ]),

                SelectFilter::make('status')
                    ->options([
                        'open' => 'Open',
                        'in_progress' => 'In Progress',
                        'testing' => 'Testing',
                        'resolved' => 'Resolved',
                        'closed' => 'Closed',
                        'rejected' => 'Rejected',
                    ]),

                SelectFilter::make('category')
                    ->options([
                        'ui' => 'UI/Frontend',
                        'backend' => 'Backend',
                        'api' => 'API',
                        'database' => 'Database',
                        'security' => 'Security',
                        'performance' => 'Performance',
                        'other' => 'Other',
                    ]),

                SelectFilter::make('assignee')
                    ->label('Assigned To')
                    ->relationship('assignee', 'name')
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),

                Action::make('assign')
                    ->label('Assign')
                    ->icon('heroicon-o-user-plus')
                    ->color('primary')
                    ->visible(fn (Bug $record) => $record->status !== 'closed' && $record->status !== 'rejected')
                    ->form([
                        Select::make('assigned_to')
                            ->label('Assign To')
                            ->relationship('assignee', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])
                    ->action(function (Bug $record, array $data): void {
                        $record->update(['assigned_to' => $data['assigned_to']]);
                        Notification::make()
                            ->title('Bug assigned')
                            ->success()
                            ->send();
                    }),

                Action::make('resolve')
                    ->label('Mark Resolved')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Bug $record) => ! in_array($record->status, ['resolved', 'closed', 'rejected']))
                    ->form([
                        Textarea::make('fix_description')
                            ->label('Fix Description')
                            ->required()
                            ->rows(4),
                    ])
                    ->action(function (Bug $record, array $data): void {
                        $record->update([
                            'status' => 'resolved',
                            'resolved_at' => now(),
                            'fix_description' => $data['fix_description'],
                        ]);
                        Notification::make()
                            ->title('Bug marked as resolved')
                            ->success()
                            ->send();
                    }),

                Action::make('close')
                    ->label('Close')
                    ->icon('heroicon-o-x-circle')
                    ->color('gray')
                    ->visible(fn (Bug $record) => $record->status === 'resolved')
                    ->action(function (Bug $record): void {
                        $record->update([
                            'status' => 'closed',
                            'closed_at' => now(),
                        ]);
                        Notification::make()
                            ->title('Bug closed')
                            ->success()
                            ->send();
                    }),

                Action::make('reopen')
                    ->label('Reopen')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn (Bug $record) => in_array($record->status, ['resolved', 'closed', 'rejected']))
                    ->action(function (Bug $record): void {
                        $record->update([
                            'status' => 'open',
                            'resolved_at' => null,
                            'closed_at' => null,
                        ]);
                        Notification::make()
                            ->title('Bug reopened')
                            ->warning()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    Action::make('bulkAssign')
                        ->label('Assign to...')
                        ->icon('heroicon-o-user-plus')
                        ->form([
                            Select::make('assigned_to')
                                ->label('Assign To')
                                ->relationship('assignee', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),
                        ])
                        ->action(function (iterable $records, array $data): void {
                            foreach ($records as $record) {
                                if ($record instanceof Bug) {
                                    $record->update(['assigned_to' => $data['assigned_to']]);
                                }
                            }
                            Notification::make()
                                ->title('Bugs assigned')
                                ->success()
                                ->send();
                        }),

                    Action::make('bulkResolve')
                        ->label('Mark as Resolved')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->form([
                            Textarea::make('fix_description')
                                ->label('Fix Description (applied to all)')
                                ->required()
                                ->rows(4),
                        ])
                        ->action(function (iterable $records, array $data): void {
                            foreach ($records as $record) {
                                if ($record instanceof Bug && ! in_array($record->status, ['resolved', 'closed', 'rejected'])) {
                                    $record->update([
                                        'status' => 'resolved',
                                        'resolved_at' => now(),
                                        'fix_description' => $data['fix_description'],
                                    ]);
                                }
                            }
                            Notification::make()
                                ->title('Bugs marked as resolved')
                                ->success()
                                ->send();
                        }),

                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}