<?php

namespace App\Filament\Resources\DownloadLinks\Pages;

use App\Filament\Resources\DownloadLinks\DownloadLinkResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDownloadLink extends CreateRecord
{
    protected static string $resource = DownloadLinkResource::class;
}
