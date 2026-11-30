<?php

namespace App\Filament\Resources\AdminAuditLogs\Pages;

use App\Filament\Resources\AdminAuditLogs\AdminAuditLogResource;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Schemas\Schema;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminAuditLog extends ViewRecord
{
    protected static string $resource = AdminAuditLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Action Details')
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Performed By')
                            ->icon('heroicon-m-user')
                            ->weight('bold'),

                        TextEntry::make('action')
                            ->label('Action')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'create' => 'success',
                                'update' => 'warning',
                                'delete' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                        TextEntry::make('resource_type')
                            ->label('Resource Type')
                            ->formatStateUsing(fn (?string $state): string => $state ? ucfirst(str_replace('_', ' ', $state)) : '—'),

                        TextEntry::make('resource_id')
                            ->label('Resource ID')
                            ->placeholder('—'),

                        TextEntry::make('created_at')
                            ->label('Timestamp')
                            ->dateTime('l, F j, Y \a\t g:i A')
                            ->icon('heroicon-m-clock'),
                    ])
                    ->columns(2),

                Section::make('Request Details')
                    ->schema([
                        TextEntry::make('method')
                            ->label('HTTP Method')
                            ->badge()
                            ->color(fn (string $state): string => match (strtoupper($state)) {
                                'GET' => 'gray',
                                'POST' => 'success',
                                'PUT', 'PATCH' => 'warning',
                                'DELETE' => 'danger',
                                default => 'gray',
                            }),

                        TextEntry::make('url')
                            ->label('URL')
                            ->copyable()
                            ->copyMessage('URL copied!')
                            ->placeholder('—'),

                        TextEntry::make('ip_address')
                            ->label('IP Address')
                            ->copyable()
                            ->copyMessage('IP copied!')
                            ->placeholder('—'),

                        TextEntry::make('status_code')
                            ->label('Response Status')
                            ->color(fn (int $state): string => match (true) {
                                $state >= 500 => 'danger',
                                $state >= 400 => 'warning',
                                $state >= 300 => 'info',
                                default => 'success',
                            })
                            ->placeholder('—'),

                        TextEntry::make('user_agent')
                            ->label('User Agent')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Data Changes')
                    ->schema([
                        KeyValueEntry::make('old_values')
                            ->label('Previous Values')
                            ->keyLabel('Field')
                            ->valueLabel('Old Value')
                            ->columnSpanFull(),

                        KeyValueEntry::make('new_values')
                            ->label('New Values')
                            ->keyLabel('Field')
                            ->valueLabel('New Value')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->visible(fn ($record) => !empty($record->old_values) || !empty($record->new_values)),
            ]);
    }
}