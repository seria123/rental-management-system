<?php

namespace App\Filament\Resources\FailedJobs\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FailedJobForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('uuid')
                    ->label('UUID')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('connection')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('queue')
                    ->disabled()
                    ->dehydrated(false),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'failed' => 'Failed',
                        'retrying' => 'Retrying',
                        'resolved' => 'Resolved',
                        'ignored' => 'Ignored',
                    ])
                    ->native(false)
                    ->required(),

                TextInput::make('retry_count')
                    ->label('Retry Count')
                    ->numeric()
                    ->minValue(0)
                    ->default(0),

                TextInput::make('exception_class')
                    ->label('Exception Class')
                    ->disabled()
                    ->dehydrated(false),

                DateTimePicker::make('failed_at')
                    ->label('Failed At')
                    ->disabled()
                    ->dehydrated(false),

                Textarea::make('resolution_notes')
                    ->label('Resolution Notes')
                    ->rows(4)
                    ->columnSpanFull(),

                KeyValue::make('payload')
                    ->label('Job Payload')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),

                Textarea::make('exception')
                    ->label('Exception')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull()
                    ->rows(10),
            ]);
    }
}