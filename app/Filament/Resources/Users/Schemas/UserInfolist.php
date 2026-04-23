<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Details')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Full Name'),

                        TextEntry::make('email')
                            ->label('Email'),

                        TextEntry::make('roles.name')
                            ->label('Role')
                            ->badge()
                            ->formatStateUsing(fn (?string $state) => match ($state) {
                                'admin' => 'Admin',
                                'managing_director' => 'Managing Director',
                                'developer' => 'Developer',
                                'project_manager' => 'Project Manager',
                                'viewer' => 'Viewer',
                                default => $state,
                            }),
                    ])
                    ->columns(2),
            ]);
    }
}