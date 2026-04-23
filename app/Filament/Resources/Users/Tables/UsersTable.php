<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Full Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn (?string $state) => match ($state) {
                        'admin' => 'Admin',
                        'managing_director' => 'Managing Director',
                        'developer' => 'Developer',
                        'project_manager' => 'Project Manager',
                        'viewer' => 'Viewer',
                        default => $state,
                    }),

            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()
                        ->color('primary'),

                    EditAction::make()
                        ->color('primary'),

                    DeleteAction::make()
                        ->color('danger')
                        ->visible(fn ($record) => $record->id !== auth()->id()),
                ])
                    ->icon('heroicon-o-ellipsis-vertical')
                    ->tooltip('Actions'),
            ])
            ->toolbarActions([
                DeleteBulkAction::make()
                    ->label('Delete')
                    ->color('danger')
                    ->deselectRecordsAfterCompletion()
                    ->requiresConfirmation()
                    ->action(function ($records) {
                        $records
                            ->reject(fn ($record) => $record->id === auth()->id())
                            ->each
                            ->delete();
                    }),
            ]);
    }
}