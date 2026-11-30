<?php

namespace App\Filament\Resources\SupportTickets\Tables;

use App\Filament\Resources\SupportTickets\Pages\ViewSupportTicket;
use App\Models\SupportTicket;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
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

class SupportTicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('ticket_number')
                    ->label('Ticket')
                    ->searchable()
                    ->weight('medium')
                    ->copyable(),

                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—'),

                TextColumn::make('subject')
                    ->label('Subject')
                    ->searchable()
                    ->limit(50),

                BadgeColumn::make('priority')
                    ->label('Priority')
                    ->colors([
                        'danger' => ['high', 'critical'],
                        'warning' => 'medium',
                        'info' => 'low',
                    ])
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->searchable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'danger' => 'open',
                        'warning' => 'pending',
                        'info' => 'in_progress',
                        'success' => ['resolved', 'closed'],
                    ])
                    ->formatStateUsing(fn (string $state) => ucwords(str_replace('_', ' ', $state)))
                    ->searchable(),

                TextColumn::make('assignee.name')
                    ->label('Assigned To')
                    ->sortable()
                    ->toggleable()
                    ->placeholder('Unassigned'),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->since(),

                TextColumn::make('resolved_at')
                    ->label('Resolved')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'open' => 'Open',
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'resolved' => 'Resolved',
                        'closed' => 'Closed',
                    ]),

                SelectFilter::make('priority')
                    ->options([
                        'low' => 'Low',
                        'medium' => 'Medium',
                        'high' => 'High',
                        'critical' => 'Critical',
                    ]),

                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label('Category')
                    ->preload(),

                SelectFilter::make('assignee')
                    ->label('Assigned To')
                    ->relationship('assignee', 'name')
                    ->preload(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->url(fn (SupportTicket $record) => ViewSupportTicket::getUrl(['record' => $record])),
                    EditAction::make(),

                    Action::make('assign')
                        ->label('Assign')
                        ->icon('heroicon-o-user-plus')
                        ->color('primary')
                        ->visible(fn (SupportTicket $record) => ! in_array($record->status, ['resolved', 'closed']))
                        ->form([
                            Select::make('assigned_to')
                                ->label('Assign To')
                                ->relationship('assignee', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),
                        ])
                        ->action(function (SupportTicket $record, array $data): void {
                            $record->update(['assigned_to' => $data['assigned_to']]);
                            Notification::make()
                                ->title('Ticket assigned')
                                ->success()
                                ->send();
                        }),

                    Action::make('resolve')
                        ->label('Resolve')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->visible(fn (SupportTicket $record) => ! in_array($record->status, ['resolved', 'closed']))
                        ->form([
                            Textarea::make('resolution_notes')
                                ->label('Resolution Notes')
                                ->rows(3)
                                ->required(),
                        ])
                        ->action(function (SupportTicket $record, array $data): void {
                            $record->update([
                                'status' => 'resolved',
                                'resolved_at' => now(),
                            ]);
                            Notification::make()
                                ->title('Ticket resolved')
                                ->success()
                                ->send();
                        }),

                    Action::make('close')
                        ->label('Close')
                        ->icon('heroicon-o-x-circle')
                        ->color('gray')
                        ->visible(fn (SupportTicket $record) => $record->status === 'resolved')
                        ->action(function (SupportTicket $record): void {
                            $record->update([
                                'status' => 'closed',
                            ]);
                            Notification::make()
                                ->title('Ticket closed')
                                ->success()
                                ->send();
                        }),

                    DeleteAction::make(),
                ]),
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
                                if ($record instanceof SupportTicket) {
                                    $record->update(['assigned_to' => $data['assigned_to']]);
                                }
                            }
                            Notification::make()
                                ->title('Tickets assigned')
                                ->success()
                                ->send();
                        }),

                    Action::make('bulkResolve')
                        ->label('Mark Resolved')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->form([
                            Textarea::make('resolution_notes')
                                ->label('Resolution Notes (applied to all)')
                                ->rows(3)
                                ->required(),
                        ])
                        ->action(function (iterable $records, array $data): void {
                            foreach ($records as $record) {
                                if ($record instanceof SupportTicket && ! in_array($record->status, ['resolved', 'closed'])) {
                                    $record->update([
                                        'status' => 'resolved',
                                        'resolved_at' => now(),
                                    ]);
                                }
                            }
                            Notification::make()
                                ->title('Tickets marked as resolved')
                                ->success()
                                ->send();
                        }),

                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}