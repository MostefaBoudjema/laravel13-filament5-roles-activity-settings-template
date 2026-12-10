<?php

namespace App\Filament\Resources\Concerns;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

use function Filament\Support\generate_search_column_expression;
use function Filament\Support\generate_search_term_expression;

trait HasLocalizedNameGlobalSearch
{
    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['code', 'name'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string | Htmlable
    {
        if (method_exists($record, 'getLocalizedName')) {
            return $record->getLocalizedName();
        }

        return parent::getGlobalSearchResultTitle($record);
    }

    protected static function applyGlobalSearchAttributeConstraints(Builder $query, string $search): void
    {
        /** @var Connection $databaseConnection */
        $databaseConnection = $query->getConnection();
        $isForcedCaseInsensitive = static::isGlobalSearchForcedCaseInsensitive();

        $search = generate_search_term_expression($search, $isForcedCaseInsensitive, $databaseConnection);

        if (! static::shouldSplitGlobalSearchTerms()) {
            static::applyLocalizedCodeOrNameConstraint($query, $search, $databaseConnection, $isForcedCaseInsensitive);

            return;
        }

        $searchWords = array_filter(
            str_getcsv(preg_replace('/(\s|\x{3164}|\x{1160})+/u', ' ', $search), separator: ' ', escape: '\\'),
            fn ($word): bool => filled($word),
        );

        foreach ($searchWords as $searchWord) {
            static::applyLocalizedCodeOrNameConstraint($query, $searchWord, $databaseConnection, $isForcedCaseInsensitive);
        }
    }

    private static function applyLocalizedCodeOrNameConstraint(
        Builder $query,
        string $searchWord,
        Connection $databaseConnection,
        ?bool $isForcedCaseInsensitive,
    ): void {
        $query->where(function (Builder $query) use ($searchWord, $databaseConnection, $isForcedCaseInsensitive): void {
            $query->where(
                generate_search_column_expression($query->qualifyColumn('code'), $isForcedCaseInsensitive, $databaseConnection),
                'like',
                "%{$searchWord}%",
            )->orWhereLocalizedNameLike($searchWord);
        });
    }
}
