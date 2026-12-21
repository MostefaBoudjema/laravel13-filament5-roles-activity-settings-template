<?php

namespace App\Filament\Resources;

use App\Filament\GlobalSearch\AutoGlobalSearchProvider;
use Filament\Resources\Resource;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

abstract class BaseResource extends Resource
{

    protected static string | UnitEnum | null $navigationGroup = null;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::User;
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getEloquentQuery()->count();
    }

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        $attributes = parent::getGloballySearchableAttributes();

        if ($attributes !== []) {
            return $attributes;
        }

        return AutoGlobalSearchProvider::resolveSearchableAttributes(static::getModel());
    }

    public static function getGlobalSearchResultTitle(Model $record): string | Htmlable
    {
        if (static::hasRecordTitle()) {
            return parent::getGlobalSearchResultTitle($record);
        }

        return AutoGlobalSearchProvider::resolveRecordTitle(
            $record,
            static::getGloballySearchableAttributes(),
            static::getModelLabel(),
        );
    }
}
