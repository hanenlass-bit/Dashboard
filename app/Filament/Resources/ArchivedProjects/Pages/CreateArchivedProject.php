<?php

namespace App\Filament\Resources\ArchivedProjects\Pages;

use App\Filament\Resources\ArchivedProjects\ArchivedProjectResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArchivedProject extends CreateRecord
{
    protected static string $resource = ArchivedProjectResource::class;
}
