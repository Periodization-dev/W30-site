<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('role')
                    ->maxLength(255),
                Textarea::make('content')
                    ->required()
                    ->maxLength(65535),
                FileUpload::make('avatar_path')
                    ->image()
                    ->disk('public')
                    ->directory('testimonials')
                    ->visibility('public'),
                Toggle::make('is_visible')
                    ->required(),
            ]);
    }
}
