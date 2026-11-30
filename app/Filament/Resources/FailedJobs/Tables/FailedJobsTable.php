<?php

namespace App\Filament\Resources\FailedJobs\Tables;

use App\Models\FailedJob;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FailedJobsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('failed_at', 'desc')
            ->columns([
                TextColumn::make('uuid')
                    ->label('UUID')
                    ->searchable()
                    ->limit(20)
                    ->fontFamily('mono')
                    ->weight('medium')
                    ->copyable(),

                TextColumn::make('queue')
                    ->label('Queue')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('job_name')
                    ->label('Job')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->limit(50),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'danger' => ['failed', 'retrying'],
                        'success' => 'resolved',
                        'gray' => 'ignored',
                    ])
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('exception_class')
                    ->label('Exception')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(fn (FailedJob $record) => $record->exception_class),

                TextColumn::make('retry_count')
                    ->label('Retries')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('failed_at')
                    ->label('Failed At')
                    ->dateTime()
                    ->sortable()
                    ->since(),

                TextColumn::make('resolved_at')
                    ->label('Resolved At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('resolver.name')
                    ->label('Resolved By')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'failed' => 'Failed',
                        'retrying' => 'Retrying',
                        'resolved' => 'Resolved',
                        'ignored' => 'Ignored',
                    ]),

                SelectFilter::make('queue')
                    ->options(fn () => FailedJob::query()
                        ->distinct()
                        ->pluck('queue', 'queue')
                        ->toArray())
                    ->label('Queue'),
            ])
            ->recordActions([
                Action::make('viewDetails')
                    ->label('View Details')
                    ->icon('heroicon-o-eye')
                    ->url(fn (FailedJob $record) => ViewFailedJob::getUrl(['record' => $record])),

                Action::make('retry')
                    ->label('Retry')
                    ->icon('heroicon-o-arrow-path')
                    ->color('primary')
                    ->visible(fn (FailedJob $record) => in_array($record->status, ['failed', 'retrying']))
                    ->requiresConfirmation()
                    ->action(function (FailedJob $record): void {
                        // Dispatch the job again
                        $payload = $record->payload;
                        if (is_string($payload)) {
                            $payload = json_decode($payload, true);
                        }
                        
                        if (isset($payload['job'])) {
                            $job = unserialize($payload['job']);
                            if ($job) {
                                $job->retry($record->connection);
                            }
                        }
                        
                        $record->update([
                            'status' => 'retrying',
                            'retry_count' => $record->retry_count + 1,
                        ]);

                        Notification::make()
                            ->title('Job queued for retry')
                            ->success()
                            ->send();
                    }),

                Action::make('resolve')
                    ->label('Mark Resolved')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (FailedJob $record) => $record->status !== 'resolved' && $record->status !== 'ignored')
                    ->form([
                        Textarea::make('resolution_notes')
                            ->label('Resolution Notes')
                            ->rows(3)
                            ->placeholder('How was this resolved?'),
                    ])
                    ->action(function (FailedJob $record, array $data): void {
                        $record->update([
                            'status' => 'resolved',
                            'resolved_at' => now(),
                            'resolved_by' => auth()->id(),
                            'resolution_notes' => $data['resolution_notes'],
                        ]);
                        Notification::make()
                            ->title('Job marked as resolved')
                            ->success()
                            ->send();
                    }),

                Action::make('ignore')
                    ->label('Ignore')
                    ->icon('heroicon-o-x-circle')
                    ->color('gray')
                    ->visible(fn (FailedJob $record) => $record->status !== 'ignored')
                    ->form([
                        Textarea::make('resolution_notes')
                            ->label('Reason for Ignoring')
                            ->rows(3)
                            ->required(),
                    ])
                    ->action(function (FailedJob $record, array $data): void {
                        $record->update([
                            'status' => 'ignored',
                            'resolved_at' => now(),
                            'resolved_by' => auth()->id(),
                            'resolution_notes' => $data['resolution_notes'],
                        ]);
                        Notification::make()
                            ->title('Job ignored')
                            ->warning()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    Action::make('bulkRetry')
                        ->label('Retry Selected')
                        ->icon('heroicon-o-arrow-path')
                        ->color('primary')
                        ->requiresConfirmation()
                        ->action(function (iterable $records): void {
                            $count = 0;
                            foreach ($records as $record) {
                                if ($record instanceof FailedJob && in_array($record->status, ['failed', 'retrying'])) {
                                    $record->update([
                                        'status' => 'retrying',
                                        'retry_count' => $record->retry_count + 1,
                                    ]);
                                    $count++;
                                }
                            }
                            Notification::make()
                                ->title("{$count} job(s) queued for retry")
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
                            $count = 0;
                            foreach ($records as $record) {
                                if ($record instanceof FailedJob && ! in_array($record->status, ['resolved', 'ignored'])) {
                                    $record->update([
                                        'status' => 'resolved',
                                        'resolved_at' => now(),
                                        'resolved_by' => auth()->id(),
                                        'resolution_notes' => $data['resolution_notes'],
                                    ]);
                                    $count++;
                                }
                            }
                            Notification::make()
                                ->title("{$count} job(s) marked as resolved")
                                ->success()
                                ->send();
                        }),

                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}