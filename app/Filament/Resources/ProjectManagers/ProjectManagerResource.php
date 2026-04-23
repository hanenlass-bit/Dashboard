<?php

namespace App\Filament\Resources\ProjectManagers;

use App\Filament\Resources\ProjectManagers\Pages\CreateProjectManager;
use App\Filament\Resources\ProjectManagers\Pages\EditProjectManager;
use App\Filament\Resources\ProjectManagers\Pages\ListProjectManagers;
use App\Filament\Resources\ProjectManagers\Schemas\ProjectManagerForm;
use App\Filament\Resources\ProjectManagers\Tables\ProjectManagersTable;
use App\Models\ProjectManager;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProjectManagerResource extends Resource
{
    protected static ?string $model = ProjectManager::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Project Manager';

    protected static ?string $modelLabel = 'Project Manager';

    protected static ?int $navigationSort = 3;

    protected static ?string $pluralModelLabel = 'Project Managers';

    public static function form(Schema $schema): Schema
    {
        return ProjectManagerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjectManagersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->hasRole([
            'admin',
            'managing_director',
            'project_manager',
        ]);
    }

    public static function canViewAny(): bool
    {
        return auth()->check() && auth()->user()->hasRole([
            'admin',
            'managing_director',
            'project_manager',
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjectManagers::route('/'),
            'create' => CreateProjectManager::route('/create'),
            'edit' => EditProjectManager::route('/{record}/edit'),
        ];
    }
}