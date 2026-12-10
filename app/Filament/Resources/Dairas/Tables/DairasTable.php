<?php

namespace App\Filament\Resources\Dairas\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DairasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('name')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('wilaya.code')->label('Wilaya')->sortable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('communes_count')->counts('communes')->label('Communes')->toggleable(isToggledHiddenByDefault: false),
            ])
            ->actions([EditAction::make(), DeleteAction::make()]);
    }
}
