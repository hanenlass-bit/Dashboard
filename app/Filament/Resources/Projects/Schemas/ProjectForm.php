<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Overview')
                    ->columns(2)
                    ->schema([
                        TextInput::make('customer')
                            ->label('Customer')
                            ->required(),

                        TextInput::make('domain')
                            ->label('Domain')
                            ->placeholder('example.com')
                            ->required()
                            ->dehydrateStateUsing(function ($state) {
                                if (! $state) {
                                    return $state;
                                }

                                $state = trim((string) $state);
                                $state = preg_replace('#^https?://#i', '', $state);
                                $state = preg_replace('#^www\.#i', '', $state);
                                $state = rtrim($state, '/');

                                return mb_strtolower($state);
                            }),

                        Select::make('cms')
                            ->label('CMS')
                            ->options([
                                'wordpress' => 'WordPress',
                                'typo3' => 'TYPO3',
                                'shopware' => 'Shopware',
                                'pimcore' => 'Pimcore',
                                'kirby' => 'Kirby',
                                'blätterkatalog' => 'Blätterkatalog',
                                'symfony' => 'Symfony',
                            ])
                            ->searchable(),

                        TextInput::make('cms_version')
                            ->label('CMS Version'),

                        Select::make('hosting')
                            ->label('Hosting')
                            ->options([
                                'internal' => 'Internal',
                                'external' => 'External',
                            ])
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state) {
                                if ($state === 'internal') {
                                    $set('hosting_provider_external', null);
                                }

                                if ($state === 'external') {
                                    $set('hosting_provider_internal', null);
                                }
                            }),

                        Select::make('developer_id')
                            ->label('Developer')
                            ->relationship('developer', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('project_manager_id')
                            ->label('Project Manager')
                            ->relationship('projectManager', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),

                Section::make('Hosting')
                    ->columns(2)
                    ->schema([
                        Hidden::make('hosting_provider')
                            ->dehydrateStateUsing(function (Get $get) {
                                return $get('hosting') === 'internal'
                                    ? $get('hosting_provider_internal')
                                    : $get('hosting_provider_external');
                            }),

                        Select::make('hosting_provider_internal')
                            ->label('Hosting Provider')
                            ->options([
                                'dogado-koopa' => 'dogado-Koopa',
                                'dogado-yoshi' => 'dogado-Yoshi',
                                'hetzner-cloud' => 'Hetzner Cloud',
                            ])
                            ->searchable()
                            ->visible(fn (Get $get): bool => $get('hosting') === 'internal')
                            ->dehydrated(false)
                            ->afterStateHydrated(function ($component, ?string $state, $record) {
                                if (filled($state) || ! $record || $record->hosting !== 'internal') {
                                    return;
                                }

                                $map = [
                                    'dogado-koopa' => 'dogado-koopa',
                                    'Koopa' => 'dogado-koopa',
                                    'dogado-Koopa' => 'dogado-koopa',

                                    'dogado-yoshi' => 'dogado-yoshi',
                                    'Yoshi' => 'dogado-yoshi',
                                    'dogado-Yoshi' => 'dogado-yoshi',

                                    'hetzner-cloud' => 'hetzner-cloud',
                                    'Hetzner' => 'hetzner-cloud',
                                    'Hetzner Cloud' => 'hetzner-cloud',
                                ];

                                $component->state($map[$record->hosting_provider] ?? null);
                            }),

                        TextInput::make('hosting_provider_external')
                            ->label('Hosting Provider')
                            ->visible(fn (Get $get): bool => $get('hosting') === 'external')
                            ->dehydrated(false)
                            ->afterStateHydrated(function ($component, ?string $state, $record) {
                                if (filled($state) || ! $record || $record->hosting !== 'external') {
                                    return;
                                }

                                $component->state($record->hosting_provider);
                            }),

                        Select::make('hosting_access')
                            ->label('Hosting Access')
                            ->options([
                                'full_access' => 'Full Access',
                                'limited_access' => 'Limited Access',
                                'ftp_only' => 'FTP Only',
                            ]),

                        Select::make('domain_management_access')
                            ->label('Domain Management Access')
                            ->options([
                                1 => 'Yes',
                                0 => 'No',
                            ]),

                        Select::make('hosting_management_access')
                            ->label('Hosting Management Access')
                            ->options([
                                1 => 'Yes',
                                0 => 'No',
                            ]),
                    ]),

                Section::make('Technical Access')
                    ->columns(2)
                    ->schema([
                        Select::make('ftp_access')
                            ->label('FTP Access')
                            ->options([
                                1 => 'Yes',
                                0 => 'No',
                            ]),

                        Select::make('ssh_access')
                            ->label('SSH Access')
                            ->options([
                                1 => 'Yes',
                                0 => 'No',
                            ]),

                        Select::make('staging')
                            ->label('Staging')
                            ->options([
                                'activated' => 'activated',
                                'deactivated' => 'deactivated',
                                'deleted' => 'deleted',
                            ])
                            ->nullable()
                            ->afterStateHydrated(function ($component, $state, $record) {
                                if ($state) {
                                    return;
                                }

                                if ($record && $record->staging) {
                                    $component->state($record->staging);
                                }
                            }),

                        Select::make('analytics')
                            ->label('Analytics')
                            ->multiple()
                            ->options([
                                'none' => 'None',
                                'matomo' => 'Matomo',
                                'tag_manager' => 'Tag Manager',
                                'analytics' => 'Analytics',
                                'universal_analytics' => 'Universal Analytics',
                                'other' => 'Other',

                            ])
                            ->columnSpanFull(),
                    ]),

                Section::make('Project Info')
                    ->columns(2)
                    ->schema([
                        DatePicker::make('created_at')
                            ->label('Created')
                            ->native(false),

                        DatePicker::make('updated_at')
                            ->label('Updated')
                            ->native(false),

                        Textarea::make('notes')
                            ->label('Notes')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}