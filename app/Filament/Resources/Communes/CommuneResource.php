<?php

namespace App\Filament\Resources\Communes;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Concerns\HasLocalizedNameGlobalSearch;
use App\Filament\Resources\Communes\Pages\CreateCommune;
use App\Filament\Resources\Communes\Pages\EditCommune;
use App\Filament\Resources\Communes\Pages\ListCommunes;
use App\Filament\Resources\Communes\Schemas\CommuneForm;
use App\Filament\Resources\Communes\Tables\CommunesTable;
use App\Models\Commune;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CommuneResource extends BaseResource
{
    use HasLocalizedNameGlobalSearch;

    protected static ?string $model = Commune::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-s-home-modern';

    protected static string|\UnitEnum|null $navigationGroup = 'Geography';

    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('Commune');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Communes');
    }

    public static function getNavigationLabel(): string
    {
        return __('Communes');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Geography');
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with('daira');
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return array_filter([
            __('Code') => $record->code,
            __('Daira') => $record->daira?->getLocalizedName(),
        ]);
    }

    public static function form(Schema $schema): Schema
    {
        return CommuneForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommunesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommunes::route('/'),
            'create' => CreateCommune::route('/create'),
            'edit' => EditCommune::route('/{record}/edit'),
        ];
    }
}
