<?php

namespace App\Filament\Resources\ArchivedProjects;

use App\Filament\Resources\ArchivedProjects\Pages\EditArchivedProject;
use App\Filament\Resources\ArchivedProjects\Pages\ListArchivedProjects;
use App\Filament\Resources\ArchivedProjects\Pages\ViewArchivedProject;
use App\Filament\Resources\ArchivedProjects\Schemas\ArchivedProjectInfolist;
use App\Filament\Resources\ArchivedProjects\Tables\ArchivedProjectsTable;
use App\Filament\Resources\Projects\Schemas\ProjectForm;
use App\Models\ArchivedProject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ArchivedProjectResource extends Resource
{
    protected static ?string $model = ArchivedProject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static ?string $navigationLabel = 'Archive';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Archived Project';

    protected static ?string $pluralModelLabel = 'Archived Projects';

    protected static ?string $recordTitleAttribute = 'customer';

    public static function form(Schema $schema): Schema
    {
        return ProjectForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ArchivedProjectInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ArchivedProjectsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check();
    }

    public static function canViewAny(): bool
    {
        return auth()->check();
    }

    public static function canView($record): bool
    {
        return auth()->check();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return auth()->check() && auth()->user()->hasRole([
            'admin',
            'managing_director',
            'developer',
            'project_manager',
        ]);
    }

    public static function canDelete($record): bool
    {
        return auth()->check() && auth()->user()->hasRole([
            'admin',
            'managing_director',
        ]);
    }

    public static function canDeleteAny(): bool
    {
        return auth()->check() && auth()->user()->hasRole([
            'admin',
            'managing_director',
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListArchivedProjects::route('/'),
            'view' => ViewArchivedProject::route('/{record}'),
            'edit' => EditArchivedProject::route('/{record}/edit'),
        ];
    }
}