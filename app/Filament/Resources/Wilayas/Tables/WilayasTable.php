<?php

namespace App\Filament\Resources\Wilayas\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WilayasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->sortable()->searchable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('name')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('dairas_count')->counts('dairas')->label('Dairas')->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([EditAction::make(), DeleteAction::make()])
            ->defaultSort('code');
    }
}
