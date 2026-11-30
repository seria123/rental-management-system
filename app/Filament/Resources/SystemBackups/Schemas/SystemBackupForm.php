<?php

namespace App\Filament\Resources\SystemBackups\Schemas;

use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SystemBackupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g., Daily Full Backup - 2024-01-15'),

                Select::make('type')
                    ->required()
                    ->options([
                        'full' => 'Full Backup',
                        'incremental' => 'Incremental',
                        'database_only' => 'Database Only',
                        'files_only' => 'Files Only',
                    ])
                    ->default('full')
                    ->native(false),

                Select::make('status')
                    ->required()
                    ->options([
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->native(false),

                Select::make('storage_disk')
                    ->required()
                    ->options([
                        'local' => 'Local Storage',
                        's3' => 'AWS S3',
                        'spaces' => 'DigitalOcean Spaces',
                        'wasabi' => 'Wasabi',
                        'r2' => 'Cloudflare R2',
                    ])
                    ->default('local')
                    ->native(false),

                TextInput::make('file_path')
                    ->label('File Path')
                    ->placeholder('storage/backups/backup-2024-01-15.zip'),

                TextInput::make('file_size')
                    ->label('File Size (bytes)')
                    ->numeric()
                    ->minValue(0),

                TextInput::make('checksum')
                    ->label('Checksum (SHA256)')
                    ->maxLength(64)
                    ->placeholder('e.g., a1b2c3d4...'),

                DateTimePicker::make('started_at')
                    ->label('Started At')
                    ->native(false),

                DateTimePicker::make('completed_at')
                    ->label('Completed At')
                    ->native(false),

                Textarea::make('error_message')
                    ->label('Error Message')
                    ->rows(3)
                    ->columnSpanFull(),

                Textarea::make('metadata')
                    ->label('Metadata (JSON)')
                    ->rows(4)
                    ->columnSpanFull()
                    ->placeholder('{"tables": ["users", "properties"], "databases": ["mysql"]}'),

                Select::make('created_by')
                    ->label('Created By')
                    ->relationship('creator', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),
            ]);
    }
}