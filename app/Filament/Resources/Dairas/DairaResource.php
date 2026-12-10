<?php

namespace App\Filament\Resources\Dairas;

use App\Filament\Resources\Dairas\Pages\CreateDaira;
use App\Filament\Resources\Dairas\Pages\EditDaira;
use App\Filament\Resources\Dairas\Pages\ListDairas;
use App\Filament\Resources\Dairas\Schemas\DairaForm;
use App\Filament\Resources\Dairas\Tables\DairasTable;
use App\Models\Daira;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class DairaResource extends Resource
{
    protected static ?string $model = Daira::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-s-map-pin';

    protected static string|\UnitEnum|null $navigationGroup = 'Geography';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return DairaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DairasTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDairas::route('/'),
            'create' => CreateDaira::route('/create'),
            'edit' => EditDaira::route('/{record}/edit'),
        ];
    }
}
