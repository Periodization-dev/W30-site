<?php

namespace App\Filament\Resources\PricingPlans\Schemas;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PricingPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('interval')
                    ->required()
                    ->default('month'),
                TagsInput::make('features'),
                Toggle::make('is_featured')
                    ->required(),
            ]);
    }
}
