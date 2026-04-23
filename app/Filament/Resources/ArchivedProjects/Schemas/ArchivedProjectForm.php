<?php

namespace App\Filament\Resources\ArchivedProjects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ArchivedProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer')
                    ->required(),
                TextInput::make('project_manager')
                    ->default(null),
                TextInput::make('domain')
                    ->required(),
                TextInput::make('cms')
                    ->default(null),
                TextInput::make('cms_version')
                    ->default(null),
                TextInput::make('hosting')
                    ->default(null),
                TextInput::make('status')
                    ->default(null),
                Textarea::make('notes')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('hosting_provider')
                    ->default(null),
                TextInput::make('hosting_access')
                    ->default(null),
                Toggle::make('domain_management_access'),
                Toggle::make('hosting_management_access'),
                Toggle::make('ftp_access'),
                Toggle::make('ssh_access'),
                Toggle::make('staging'),
                Textarea::make('analytics')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('developer_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('project_manager_id')
                    ->numeric()
                    ->default(null),
            ]);
    }
}
