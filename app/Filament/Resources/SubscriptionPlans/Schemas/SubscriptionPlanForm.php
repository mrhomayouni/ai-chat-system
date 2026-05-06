<?php

namespace App\Filament\Resources\SubscriptionPlans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;

class SubscriptionPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Plan Name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g., Economy Basic, Pro Professional'),

                Select::make('type')
                    ->label('Subscription Type')
                    ->options([
                        'economy' => 'Economy (Internal AI)',
                        'pro' => 'Pro (External API)',
                    ])
                    ->required()
                    ->native(false),

                TextInput::make('price')
                    ->label('Price')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->prefix('$'),

                TextInput::make('duration_days')
                    ->label('Duration (Days)')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->default(30),

                TextInput::make('daily_message_limit')
                    ->label('Daily Message Limit')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->default(12),

                TextInput::make('level')
                    ->label('Level (Tier)')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->default(1),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),

                TextInput::make('description')
                    ->label('Description')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
