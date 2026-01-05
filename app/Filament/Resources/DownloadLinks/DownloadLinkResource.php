<?php

namespace App\Filament\Resources\DownloadLinks;

use App\Filament\Resources\DownloadLinks\Pages\CreateDownloadLink;
use App\Filament\Resources\DownloadLinks\Pages\EditDownloadLink;
use App\Filament\Resources\DownloadLinks\Pages\ListDownloadLinks;
use App\Filament\Resources\DownloadLinks\Schemas\DownloadLinkForm;
use App\Filament\Resources\DownloadLinks\Tables\DownloadLinksTable;
use App\Models\DownloadLink;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DownloadLinkResource extends Resource
{
    protected static ?string $model = DownloadLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'platform_name';

    public static function form(Schema $schema): Schema
    {
        return DownloadLinkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DownloadLinksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDownloadLinks::route('/'),
            'create' => CreateDownloadLink::route('/create'),
            'edit' => EditDownloadLink::route('/{record}/edit'),
        ];
    }
}
