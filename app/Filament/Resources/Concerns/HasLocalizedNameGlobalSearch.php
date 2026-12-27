<?php

namespace App\Filament\Resources\Concerns;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait HasLocalizedNameGlobalSearch
{
    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['code', 'name'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        if (method_exists($record, 'getLocalizedName')) {
            return $record->getLocalizedName();
        }

        return parent::getGlobalSearchResultTitle($record);
    }

    protected static function applyGlobalSearchAttributeConstraints(Builder $query, string $search): void
    {
        $search = trim($search);

        if ($search === '') {
            return;
        }

        if (! static::shouldSplitGlobalSearchTerms()) {
            static::applyLocalizedCodeOrNameConstraint($query, $search);

            return;
        }

        $search = mb_substr($search, 0, 1000, 'UTF-8');

        $searchWords = array_filter(
            str_getcsv(preg_replace('/(\s|\x{3164}|\x{1160})+/u', ' ', $search), separator: ' ', escape: '\\'),
            fn ($word): bool => filled($word),
        );

        if (count($searchWords) > 50) {
            $searchWords = [$search];
        }

        foreach ($searchWords as $searchWord) {
            static::applyLocalizedCodeOrNameConstraint($query, $searchWord);
        }
    }

    private static function applyLocalizedCodeOrNameConstraint(Builder $query, string $searchWord): void
    {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower(trim($searchWord), 'UTF-8'));
        $qualifiedColumn = $query->qualifyColumn('code');

        $query->where(function (Builder $query) use ($searchWord, $escaped, $qualifiedColumn): void {
            $query->whereRaw("LOWER({$qualifiedColumn}) LIKE ?", ["%{$escaped}%"])
                ->orWhereLocalizedNameLike($searchWord);
        });
    }
}
