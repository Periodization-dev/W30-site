<?php

namespace App\Filament\Resources\DownloadLinks\Pages;

use App\Filament\Resources\DownloadLinks\DownloadLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDownloadLinks extends ListRecords
{
    protected static string $resource = DownloadLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
