<?php

namespace App\Filament\Resources\Wilayas\Tables;

use App\Models\Commune;
use App\Models\Daira;
use App\Models\Wilaya;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class WilayasTable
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
                    ->getStateUsing(fn (Wilaya $record): string => $record->getLocalizedName())
                    ->searchable(isIndividual: true, isGlobal: false, query: fn (Builder $query, string $search): Builder => $query->whereLocalizedNameLike($search))
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByLocalizedName($direction))
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('dairas_count')->counts('dairas')->label(__('Dairas'))->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('dairas.name')
                    ->label(__('Related Dairas'))
                    ->getStateUsing(fn (Wilaya $record): array => $record->dairas->map(fn (Daira $daira): string => $daira->getLocalizedName())->all())
                    ->searchable(
                        isIndividual: true,
                        isGlobal: false,
                        query: fn (Builder $query, string $search): Builder => $query->whereHas('dairas', fn (Builder $dairaQuery): Builder => $dairaQuery->whereLocalizedNameLike($search)),
                    )
                    ->badge()
                    ->wrap()
                    ->width('15rem')
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('communes_count')->counts('communes')->label(__('Communes'))->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('communes.name')
                    ->label(__('Related Communes'))
                    ->getStateUsing(fn (Wilaya $record): array => $record->communes->map(fn (Commune $commune): string => $commune->getLocalizedName())->all())
                    ->searchable(
                        isIndividual: true,
                        isGlobal: false,
                        query: fn (Builder $query, string $search): Builder => $query->whereHas('communes', fn (Builder $communeQuery): Builder => $communeQuery->whereLocalizedNameLike($search)),
                    )
                    ->badge()
                    ->wrap()
                    ->width('15rem')
                    ->toggleable(isToggledHiddenByDefault: false),
                ToggleColumn::make('is_active')
                    ->label(__('Active'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('created_at')
                    ->label(__('Created at'))
                    ->dateTime()
                    ->searchable(
                        isIndividual: true,
                        isGlobal: false,
                        query: fn (Builder $query, string $search): Builder => $query->where('created_at', 'like', "%{$search}%"),
                    )
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([EditAction::make(), DeleteAction::make()])
            ->defaultSort('code');
    }
}
