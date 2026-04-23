<?php

namespace App\Filament\Resources\ArchivedProjects\Pages;

use App\Filament\Resources\ArchivedProjects\ArchivedProjectResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewArchivedProject extends ViewRecord
{
    protected static string $resource = ArchivedProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->visible(fn () => auth()->user()->hasRole([
                    'admin',
                    'managing_director',
                    'developer',
                    'project_manager',
                ])),
        ];
    }
}