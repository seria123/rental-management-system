<?php

namespace App\Filament\Resources\Bugs\Schemas;

use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BugForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),

                Select::make('severity')
                    ->required()
                    ->options([
                        'critical' => 'Critical',
                        'high' => 'High',
                        'medium' => 'Medium',
                        'low' => 'Low',
                    ])
                    ->default('medium')
                    ->native(false),

                Select::make('status')
                    ->required()
                    ->options([
                        'open' => 'Open',
                        'in_progress' => 'In Progress',
                        'testing' => 'Testing',
                        'resolved' => 'Resolved',
                        'closed' => 'Closed',
                        'rejected' => 'Rejected',
                    ])
                    ->default('open')
                    ->native(false),

                Select::make('category')
                    ->options([
                        'ui' => 'UI/Frontend',
                        'backend' => 'Backend',
                        'api' => 'API',
                        'database' => 'Database',
                        'security' => 'Security',
                        'performance' => 'Performance',
                        'other' => 'Other',
                    ])
                    ->native(false)
                    ->searchable(),

                Select::make('reported_by')
                    ->label('Reported By')
                    ->relationship('reporter', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->default(auth()->id()),

                Select::make('assigned_to')
                    ->label('Assigned To')
                    ->relationship('assignee', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Textarea::make('steps_to_reproduce')
                    ->label('Steps to Reproduce')
                    ->columnSpanFull()
                    ->rows(5),

                Textarea::make('investigation_notes')
                    ->label('Investigation Notes')
                    ->columnSpanFull()
                    ->rows(5),

                Textarea::make('fix_description')
                    ->label('Fix Description')
                    ->columnSpanFull()
                    ->rows(5),

                TextInput::make('environment')
                    ->placeholder('e.g., production, staging, development'),

                TextInput::make('version')
                    ->placeholder('e.g., 1.2.3'),

                DateTimePicker::make('resolved_at')
                    ->label('Resolved At')
                    ->native(false),

                DateTimePicker::make('closed_at')
                    ->label('Closed At')
                    ->native(false),
            ]);
    }
}