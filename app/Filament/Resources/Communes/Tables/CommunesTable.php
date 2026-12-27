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
                TextColumn::make('code')
                    ->label(__('Code'))
                    ->sortable()
                    ->searchable(isIndividual: true, isGlobal: false, query: function (Builder $query, string $search): Builder {
                        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower(trim($search), 'UTF-8'));
                        $qualifiedColumn = $query->qualifyColumn('code');

                        return $query->whereRaw("LOWER({$qualifiedColumn}) LIKE ?", ["%{$escaped}%"]);
                    })
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->getStateUsing(fn (Commune $record): string => $record->getLocalizedName())
                    ->searchable(isIndividual: true, isGlobal: false, query: fn (Builder $query, string $search): Builder => $query->whereLocalizedNameLike($search))
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByLocalizedName($direction))
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('daira.name')
                    ->label(__('Daira'))
                    ->getStateUsing(fn (Commune $record): string => $record->daira?->getLocalizedName() ?? '')
                    ->sortable()
                    ->searchable(isIndividual: true, isGlobal: false, query: function (Builder $query, string $search): Builder {
                        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower(trim($search), 'UTF-8'));

                        return $query->whereHas('daira', function (Builder $dairaQuery) use ($search, $escaped): void {
                            $dairaQuery->whereLocalizedNameLike($search)
                                ->orWhereHas('wilaya', function (Builder $wilayaQuery) use ($escaped): void {
                                    $qualifiedColumn = $wilayaQuery->qualifyColumn('code');
                                    $wilayaQuery->whereRaw("LOWER({$qualifiedColumn}) LIKE ?", ["%{$escaped}%"]);
                                });
                        });
                    })
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('latitude')->label(__('Latitude'))->numeric(decimalPlaces: 6)->searchable(isIndividual: true, isGlobal: false)->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('longitude')->label(__('Longitude'))->numeric(decimalPlaces: 6)->searchable(isIndividual: true, isGlobal: false)->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('price')->label(__('Price'))->numeric()->suffix(__(' DA'))->searchable(isIndividual: true, isGlobal: false)->sortable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('duration')->label(__('Duration'))->suffix(__(' days'))->searchable(isIndividual: true, isGlobal: false)->sortable()->toggleable(isToggledHiddenByDefault: false),
                ToggleColumn::make('is_active')
                    ->label(__('Active'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->actions([EditAction::make(), DeleteAction::make()]);
    }
}
