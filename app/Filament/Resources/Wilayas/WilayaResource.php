<?php

namespace App\Filament\Resources\Wilayas;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Concerns\HasLocalizedNameGlobalSearch;
use App\Filament\Resources\Wilayas\Pages\CreateWilaya;
use App\Filament\Resources\Wilayas\Pages\EditWilaya;
use App\Filament\Resources\Wilayas\Pages\ListWilayas;
use App\Filament\Resources\Wilayas\Schemas\WilayaForm;
use App\Filament\Resources\Wilayas\Tables\WilayasTable;
use App\Models\Wilaya;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class WilayaResource extends BaseResource
{
    use HasLocalizedNameGlobalSearch;

    protected static ?string $model = Wilaya::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-s-map';

    protected static string|\UnitEnum|null $navigationGroup = 'Geography';

    protected static ?int $navigationSort = 1;

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return array_filter([
            __('Code') => $record->code,
        ]);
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
