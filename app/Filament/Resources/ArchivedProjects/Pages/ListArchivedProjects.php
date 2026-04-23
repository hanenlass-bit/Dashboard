<?php

namespace App\Filament\Resources\ArchivedProjects\Pages;

use App\Filament\Resources\ArchivedProjects\ArchivedProjectResource;
use Filament\Resources\Pages\ListRecords;

class ListArchivedProjects extends ListRecords
{
    protected static string $resource = ArchivedProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}