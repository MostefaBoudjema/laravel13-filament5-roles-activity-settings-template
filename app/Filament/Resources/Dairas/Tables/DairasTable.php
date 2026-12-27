<?php

namespace App\Filament\Resources\Dairas\Tables;

use App\Models\Commune;
use App\Models\Daira;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DairasTable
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
                    ->getStateUsing(fn (Daira $record): string => $record->getLocalizedName())
                    ->searchable(isIndividual: true, isGlobal: false, query: fn (Builder $query, string $search): Builder => $query->whereLocalizedNameLike($search))
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByLocalizedName($direction))
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('wilaya.code')
                    ->label(__('Wilaya'))
                    ->sortable()
                    ->searchable(isIndividual: true, isGlobal: false, query: function (Builder $query, string $search): Builder {
                        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower(trim($search), 'UTF-8'));

                        return $query->whereHas('wilaya', function (Builder $wilayaQuery) use ($escaped): void {
                            $qualifiedColumn = $wilayaQuery->qualifyColumn('code');
                            $wilayaQuery->whereRaw("LOWER({$qualifiedColumn}) LIKE ?", ["%{$escaped}%"]);
                        });
                    })
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('communes_count')->counts('communes')->label(__('Communes'))->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('communes.name')
                    ->label(__('Related Communes'))
                    ->getStateUsing(fn (Daira $record): array => $record->communes->map(fn (Commune $commune): string => $commune->getLocalizedName())->all())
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
            ])
            ->actions([EditAction::make(), DeleteAction::make()]);
    }
}
