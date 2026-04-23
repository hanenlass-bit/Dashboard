<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Information')
                    ->schema([
                        TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(255)
                            ->extraInputAttributes([
                                'autocomplete' => 'off',
                            ]),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->extraInputAttributes([
                                'autocomplete' => 'off',
                                'autocapitalize' => 'off',
                                'autocorrect' => 'off',
                                'spellcheck' => 'false',
                            ]),

                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn ($state) => filled($state))
                            ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                            ->maxLength(255)
                            ->extraInputAttributes([
                                'autocomplete' => 'new-password',
                            ]),

                        Select::make('roles')
                            ->label('Role')
                            ->relationship(
                                name: 'roles',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query->orderBy('name')
                            )
                            ->getOptionLabelFromRecordUsing(fn (Role $record): string => match ($record->name) {
                                'admin' => 'Admin',
                                'managing_director' => 'Managing Director',
                                'developer' => 'Developer',
                                'project_manager' => 'Project Manager',
                                'viewer' => 'Viewer',
                                default => $record->name,
                            })
                            ->multiple(false)
                            ->preload()
                            ->searchable()
                            ->required()
                            ->disabled(fn ($record) => $record && $record->id === auth()->id())
                            ->dehydrated(fn ($record) => ! ($record && $record->id === auth()->id())),
                    ])
                    ->columns(2),
            ]);
    }
}