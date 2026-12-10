<?php

namespace App\Filament\Resources\Dairas;

use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Concerns\HasLocalizedNameGlobalSearch;
use App\Filament\Resources\Dairas\Pages\CreateDaira;
use App\Filament\Resources\Dairas\Pages\EditDaira;
use App\Filament\Resources\Dairas\Pages\ListDairas;
use App\Filament\Resources\Dairas\Schemas\DairaForm;
use App\Filament\Resources\Dairas\Tables\DairasTable;
use App\Models\Daira;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DairaResource extends BaseResource
{
    use HasLocalizedNameGlobalSearch;

    protected static ?string $model = Daira::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-s-map-pin';

    protected static string|\UnitEnum|null $navigationGroup = 'Geography';

    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return __('Daira');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Dairas');
    }

    public static function getNavigationLabel(): string
    {
        return __('Dairas');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Geography');
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with('wilaya');
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return array_filter([
            __('Code') => $record->code,
            __('Wilaya') => $record->wilaya?->getLocalizedName(),
        ]);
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
