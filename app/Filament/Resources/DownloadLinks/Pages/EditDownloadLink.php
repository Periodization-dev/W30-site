<?php

namespace App\Filament\Resources\DownloadLinks\Pages;

use App\Filament\Resources\DownloadLinks\DownloadLinkResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDownloadLink extends EditRecord
{
    protected static string $resource = DownloadLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
