<?php

namespace App\Filament\Resources\SystemBackups\Tables;

use App\Models\SystemBackup;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class SystemBackupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->weight('medium')
                    ->limit(40),

                BadgeColumn::make('type')
                    ->label('Type')
                    ->colors([
                        'primary' => 'full',
                        'info' => 'incremental',
                        'warning' => 'database_only',
                        'gray' => 'files_only',
                    ])
                    ->formatStateUsing(fn (string $state) => ucwords(str_replace('_', ' ', $state)))
                    ->searchable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'completed',
                        'danger' => ['failed', 'cancelled'],
                        'warning' => 'in_progress',
                        'gray' => 'pending',
                    ])
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->searchable(),

                TextColumn::make('storage_disk')
                    ->label('Storage')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('formatted_size')
                    ->label('Size')
                    ->sortable()
                    ->alignEnd(),

                TextColumn::make('checksum')
                    ->label('Checksum')
                    ->limit(20)
                    ->fontFamily('mono')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('duration')
                    ->label('Duration')
                    ->sortable()
                    ->alignCenter()
                    ->placeholder('—'),

                TextColumn::make('started_at')
                    ->label('Started')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('completed_at')
                    ->label('Completed')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('—'),

                TextColumn::make('creator.name')
                    ->label('Created By')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->placeholder('System'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('type')
                    ->options([
                        'full' => 'Full Backup',
                        'incremental' => 'Incremental',
                        'database_only' => 'Database Only',
                        'files_only' => 'Files Only',
                    ]),

                SelectFilter::make('storage_disk')
                    ->label('Storage')
                    ->options([
                        'local' => 'Local Storage',
                        's3' => 'AWS S3',
                        'spaces' => 'DigitalOcean Spaces',
                        'wasabi' => 'Wasabi',
                        'r2' => 'Cloudflare R2',
                    ]),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View Details')
                    ->icon('heroicon-o-eye')
                    ->url(fn (SystemBackup $record) => ViewSystemBackup::getUrl(['record' => $record])),

                Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('primary')
                    ->visible(fn (SystemBackup $record) => $record->status === 'completed' && $record->file_path)
                    ->action(function (SystemBackup $record) {
                        if ($record->file_path && Storage::disk($record->storage_disk)->exists($record->file_path)) {
                            return Storage::disk($record->storage_disk)->download($record->file_path);
                        }
                        Notification::make()
                            ->title('Backup file not found')
                            ->danger()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    Action::make('bulkDelete')
                        ->label('Delete Selected')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function (iterable $records): void {
                            foreach ($records as $record) {
                                if ($record instanceof SystemBackup) {
                                    $record->delete();
                                }
                            }
                            Notification::make()
                                ->title('Backups deleted')
                                ->success()
                                ->send();
                        }),
                ]),
            ]);
    }
}