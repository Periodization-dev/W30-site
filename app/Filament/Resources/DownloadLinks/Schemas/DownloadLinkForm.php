<?php

namespace App\Filament\Resources\DownloadLinks\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DownloadLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('platform_name')
                    ->label('Platform Name (e.g. App Store)')
                    ->required()
                    ->maxLength(255),
                TextInput::make('lead_in_text')
                    ->label('Lead-in Text (e.g. Download on the)')
                    ->placeholder('Download on the')
                    ->maxLength(255),
                TextInput::make('url')
                    ->url()
                    ->required()
                    ->maxLength(255),
                ColorPicker::make('button_bg_color')
                    ->label('Button Background Color')
                    ->rgba()
                    ->default('rgba(255, 255, 255, 1)'),
                ColorPicker::make('button_hover_bg_color')
                    ->label('Button Hover Background Color')
                    ->rgba()
                    ->default('rgba(255, 255, 255, 0.9)'),
                ColorPicker::make('button_text_color')
                    ->label('Button Text Color')
                    ->rgba()
                    ->default('rgba(0, 0, 0, 1)'),
                ColorPicker::make('button_hover_text_color')
                    ->label('Button Hover Text Color')
                    ->rgba()
                    ->default('rgba(0, 0, 0, 1)'),
                Select::make('icon_path')
                    ->label('Platform Icon')
                    ->options([
                        'apple' => 'App Store (Apple)',
                        'android' => 'Google Play (Android)',
                    ])
                    ->required(),
                TextInput::make('version')
                    ->maxLength(255),
                TextInput::make('size')
                    ->maxLength(255),
                TextInput::make('sort_order')
                    ->integer()
                    ->default(0),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
