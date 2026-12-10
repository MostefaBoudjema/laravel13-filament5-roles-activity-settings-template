<?php

namespace App\Filament\Resources\Wilayas;

use App\Filament\Resources\Wilayas\Pages\CreateWilaya;
use App\Filament\Resources\Wilayas\Pages\EditWilaya;
use App\Filament\Resources\Wilayas\Pages\ListWilayas;
use App\Filament\Resources\Wilayas\Schemas\WilayaForm;
use App\Filament\Resources\Wilayas\Tables\WilayasTable;
use App\Models\Wilaya;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class WilayaResource extends Resource
{
    protected static ?string $model = Wilaya::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-s-map';

    protected static string|\UnitEnum|null $navigationGroup = 'Geography';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return WilayaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WilayasTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWilayas::route('/'),
            'create' => CreateWilaya::route('/create'),
            'edit' => EditWilaya::route('/{record}/edit'),
        ];
    }
}
