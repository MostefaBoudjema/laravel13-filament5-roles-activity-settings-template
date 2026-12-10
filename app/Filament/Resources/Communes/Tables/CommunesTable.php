<?php

namespace App\Filament\Resources\Communes\Tables;

use App\Models\Commune;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CommunesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label(__('Code'))->sortable()->searchable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->getStateUsing(fn (Commune $record): string => $record->getLocalizedName())
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->whereLocalizedNameLike($search))
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByLocalizedName($direction))
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('daira.name')->label(__('Daira'))->getStateUsing(fn (Commune $record): string => $record->daira?->getLocalizedName() ?? '')->sortable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('price')->label(__('Price'))->numeric()->suffix(__(' DA'))->sortable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('duration')->label(__('Duration'))->suffix(__(' days'))->sortable()->toggleable(isToggledHiddenByDefault: false),
                ToggleColumn::make('is_active')
                    ->label(__('Active'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->actions([EditAction::make(), DeleteAction::make()]);
    }
}
