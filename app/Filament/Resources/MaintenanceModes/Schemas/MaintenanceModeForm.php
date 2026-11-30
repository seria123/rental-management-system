<?php

namespace App\Filament\Resources\MaintenanceModes\Schemas;

use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MaintenanceModeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Toggle::make('is_active')
                    ->label('Active')
                    ->required()
                    ->default(false)
                    ->helperText('Only one maintenance mode can be active at a time.'),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->default('System Maintenance')
                    ->placeholder('e.g., Scheduled Maintenance'),

                Textarea::make('message')
                    ->label('Maintenance Message')
                    ->rows(4)
                    ->columnSpanFull()
                    ->placeholder('We are performing scheduled maintenance. Please check back later.'),

                Textarea::make('allowed_ips')
                    ->label('Allowed IPs')
                    ->rows(3)
                    ->columnSpanFull()
                    ->placeholder('192.168.1.0/24, 10.0.0.1, 203.0.113.*')
                    ->helperText('Comma-separated list of IPs/CIDR ranges allowed to bypass maintenance. Supports CIDR notation and wildcards (*).'),

                TextInput::make('secret')
                    ->label('Bypass Secret')
                    ->maxLength(64)
                    ->placeholder('Optional secret token for bypassing maintenance')
                    ->helperText('Optional: Generate a secret token that can be used to bypass maintenance via ?maintenance_secret=token'),

                DateTimePicker::make('scheduled_at')
                    ->label('Scheduled At')
                    ->native(false)
                    ->helperText('Optional: Schedule maintenance for a future time'),

                Select::make('activated_by')
                    ->label('Activated By')
                    ->relationship('activator', 'name')
                    ->searchable()
                    ->preload()
                    ->disabled()
                    ->dehydrated(false),

                Select::make('deactivated_by')
                    ->label('Deactivated By')
                    ->relationship('deactivator', 'name')
                    ->searchable()
                    ->preload()
                    ->disabled()
                    ->dehydrated(false),

                DateTimePicker::make('started_at')
                    ->label('Started At')
                    ->native(false)
                    ->disabled()
                    ->dehydrated(false),

                DateTimePicker::make('ended_at')
                    ->label('Ended At')
                    ->native(false)
                    ->disabled()
                    ->dehydrated(false),
            ]);
    }
}