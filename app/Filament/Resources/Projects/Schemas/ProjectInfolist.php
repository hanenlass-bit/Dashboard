<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Overview')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('customer')
                            ->label('Customer'),

                        TextEntry::make('domain')
                            ->label('Domain')
                            ->url(function ($record) {
                                $domain = trim($record->domain);

                                if (! str_starts_with($domain, 'http://') && ! str_starts_with($domain, 'https://')) {
                                    $domain = 'https://' . $domain;
                                }

                                return $domain;
                            })
                            ->openUrlInNewTab(),

                        TextEntry::make('cms')
                            ->label('CMS'),

                        TextEntry::make('cms_version')
                            ->label('CMS Version')
                            ->placeholder('-'),

                        TextEntry::make('hosting')
                            ->label('Hosting')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'internal' => 'Internal',
                                'external' => 'External',
                                default => '-',
                            }),

                        TextEntry::make('developer.name')
                            ->label('Developer')
                            ->placeholder('-'),

                        TextEntry::make('projectManager.name')
                            ->label('Project Manager')
                            ->placeholder('-'),
                    ]),

                Section::make('Hosting')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('hosting')
                            ->label('Hosting')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'internal' => 'Internal',
                                'external' => 'External',
                                default => '-',
                            }),

                        TextEntry::make('hosting_provider')
                            ->label('Hosting Provider')
                            ->placeholder('-'),

                        TextEntry::make('hosting_access')
                            ->label('Hosting Access')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'full_access' => 'Full Access',
                                'limited_access' => 'Limited Access',
                                'ftp_only' => 'FTP Only',
                                default => '-',
                            }),

                        TextEntry::make('domain_management_access')
                            ->label('Domain Management Access')
                            ->formatStateUsing(fn ($state): string => match ((string) $state) {
                                '1' => 'Yes',
                                '0' => 'No',
                                default => '-',
                            }),

                        TextEntry::make('hosting_management_access')
                            ->label('Hosting Management Access')
                            ->formatStateUsing(fn ($state): string => match ((string) $state) {
                                '1' => 'Yes',
                                '0' => 'No',
                                default => '-',
                            }),
                    ]),

                Section::make('Technical Access')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('ftp_access')
                            ->label('FTP Access')
                            ->formatStateUsing(fn ($state): string => match ((string) $state) {
                                '1' => 'Yes',
                                '0' => 'No',
                                default => '-',
                            }),

                        TextEntry::make('ssh_access')
                            ->label('SSH Access')
                            ->formatStateUsing(fn ($state): string => match ((string) $state) {
                                '1' => 'Yes',
                                '0' => 'No',
                                default => '-',
                            }),

                        TextEntry::make('staging')
                            ->label('Staging')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'yes' => 'Yes',
                                'no' => 'No',
                                'deactivated' => 'Deactivated',
                             default => '-',
                        }),

                        TextEntry::make('analytics')
                            ->label('Analytics')
                            ->formatStateUsing(function ($state): string {
                                if (blank($state)) {
                                    return '-';
                                }

                                $labels = [
                                    'none' => 'None',
                                    'matomo' => 'Matomo',
                                    'tag_manager' => 'Tag Manager',
                                    'universal_analytics' => 'Universal Analytics',
                                    'other' => 'Other',
                                ];

                                if (is_array($state)) {
                                    return collect($state)
                                        ->map(fn ($item) => $labels[$item] ?? $item)
                                        ->implode(', ');
                                }

                                return (string) $state;
                            })
                            ->columnSpanFull(),
                    ]),

                Section::make('Project Info')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('notes')
                            ->label('Notes')
                            ->placeholder('-')
                            ->columnSpanFull(),

                        TextEntry::make('created_at')
                            ->label('Created')
                            ->date('d.m.Y'),

                        TextEntry::make('updated_at')
                            ->label('Updated')
                            ->date('d.m.Y'),
                    ]),
            ]);
    }
}