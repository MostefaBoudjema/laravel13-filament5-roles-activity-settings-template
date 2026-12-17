<?php

namespace App\Filament\Resources\Roles\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RolesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount('permissions'))
            ->columns([
                TextColumn::make('name')
                    ->label(__('Role'))
                    ->formatStateUsing(fn (?string $state): ?string => $state ? __($state) : null)
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('permissions.name')
                    ->label(__('Permissions'))
                    ->badge()
                    ->separator(',')
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('permissions_count')
                    ->label(__('Permissions count'))
                    ->badge()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label(__('Created at'))
                    ->date()
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->defaultSort('permissions_count', 'desc')
            ->filters([
                // Add role-scoped filters here if needed.
            ]);    }
}