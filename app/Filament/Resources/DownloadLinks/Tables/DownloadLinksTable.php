<?php

namespace App\Filament\Resources\DownloadLinks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class DownloadLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('icon_path')
                    ->label('Platform')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'apple' => 'App Store',
                        'android' => 'Google Play',
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'apple' => 'gray',
                        'android' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('platform_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('version'),
                TextColumn::make('size'),
                ToggleColumn::make('is_active'),
                TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
