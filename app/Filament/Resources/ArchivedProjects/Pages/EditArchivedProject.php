<?php

namespace App\Filament\Resources\ArchivedProjects\Pages;

use App\Filament\Resources\ArchivedProjects\ArchivedProjectResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditArchivedProject extends EditRecord
{
    protected static string $resource = ArchivedProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),

            DeleteAction::make()
                ->visible(fn () => auth()->user()->hasRole([
                    'admin',
                    'managing_director',
                ])),
        ];
    }
}