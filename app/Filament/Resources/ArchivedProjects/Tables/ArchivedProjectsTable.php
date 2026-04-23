<?php

namespace App\Filament\Resources\ArchivedProjects\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ArchivedProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('domain')
                    ->label('Domain')
                    ->searchable()
                    ->formatStateUsing(fn (?string $state) => preg_replace('#^https?://#', '', $state ?? ''))
                    ->url(function ($record) {
                        $domain = trim($record->domain);

                        if (! str_starts_with($domain, 'http://') && ! str_starts_with($domain, 'https://')) {
                            $domain = 'https://' . $domain;
                        }

                        return $domain;
                    })
                    ->openUrlInNewTab(),

                TextColumn::make('cms')
                    ->label('CMS')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('cms_version')
                    ->label('CMS Version')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('hosting')
                    ->label('Hosting')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'internal' => 'Internal',
                        'external' => 'External',
                        default => '-',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'internal' => 'success',
                        'external' => 'info',
                        default => 'primary',
                    })
                    ->sortable(),

                ViewColumn::make('developer')
                    ->label('Developer')
                    ->view('tables.columns.developer-cell')
                    ->extraAttributes([
                        'style' => 'width: 190px; min-width: 220px;',
                    ]),

                ViewColumn::make('project_manager')
                    ->label('Project Manager')
                    ->view('tables.columns.project-manager-cell')
                    ->extraAttributes([
                        'style' => 'width: 190px; min-width: 220px;',
                    ]),
            ])
            ->filters([
                SelectFilter::make('cms')
                    ->label('CMS')
                    ->options([
                        'wordpress' => 'WordPress',
                        'typo3' => 'TYPO3',
                        'shopware' => 'Shopware',
                    ]),

                SelectFilter::make('hosting')
                    ->label('Hosting')
                    ->options([
                        'internal' => 'Hosted by us',
                        'external' => 'External hosting',
                    ]),

                Filter::make('developer')
                    ->label('Developer')
                    ->form([
                        TextInput::make('developer')
                            ->placeholder('Enter name'),
                    ])
                    ->query(fn (Builder $query, array $data) =>
                        $query->when(
                            $data['developer'] ?? null,
                            fn ($q, $value) => $q->whereHas('developer', fn ($q) => $q->where('name', 'like', "%{$value}%"))
                        )
                    ),

                Filter::make('project_manager')
                    ->label('Project Manager')
                    ->form([
                        TextInput::make('project_manager')
                            ->placeholder('Enter name'),
                    ])
                    ->query(fn (Builder $query, array $data) =>
                        $query->when(
                            $data['project_manager'] ?? null,
                            fn ($q, $value) => $q->whereHas('projectManager', fn ($q) => $q->where('name', 'like', "%{$value}%"))
                        )
                    ),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()
                        ->color('primary'),

                    EditAction::make()
                        ->color('primary')
                        ->visible(fn () => auth()->user()->hasRole([
                            'admin',
                            'managing_director',
                            'developer',
                            'project_manager',
                        ])),

                    Action::make('restore')
                        ->label('Restore')
                        ->icon('heroicon-o-arrow-uturn-left')
                        ->color('primary')
                        ->visible(fn () => auth()->user()->hasRole([
                            'admin',
                            'managing_director',
                            'developer',
                            'project_manager',
                        ]))
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            try {
                                DB::statement('CALL restore_project(?)', [$record->id]);

                                Notification::make()
                                    ->title('Project restored')
                                    ->body('The project was moved back to Projects.')
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Restore failed')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),

                    Action::make('delete')
                        ->label('Delete')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->visible(fn () => auth()->user()->hasRole([
                            'admin',
                            'managing_director',

                        ]))
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            try {
                                $record->delete();

                                Notification::make()
                                    ->title('Project deleted')
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Delete failed')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ])
                    ->icon('heroicon-o-ellipsis-vertical')
                    ->tooltip('Actions'),
            ])
            ->toolbarActions([
                //
            ]);
    }
}