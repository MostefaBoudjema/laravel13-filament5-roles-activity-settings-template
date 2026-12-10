<?php

namespace App\Filament\Resources\Communes\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CommunesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('name')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('daira.name')->label('Daira')->sortable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('price')->suffix(__(' DA'))->sortable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('duration')->suffix(' days')->sortable()->toggleable(isToggledHiddenByDefault: false),
            ])
            ->actions([EditAction::make(), DeleteAction::make()]);
    }
}
