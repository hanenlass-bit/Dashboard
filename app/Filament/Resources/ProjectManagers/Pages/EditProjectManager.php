<?php

namespace App\Filament\Resources\ProjectManagers\Pages;

use App\Filament\Resources\ProjectManagers\ProjectManagerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProjectManager extends EditRecord
{
    protected static string $resource = ProjectManagerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
