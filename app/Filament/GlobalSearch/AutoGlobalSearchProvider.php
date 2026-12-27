<?php

namespace App\Filament\GlobalSearch;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\GlobalSearch\GlobalSearchResult;
use Filament\GlobalSearch\GlobalSearchResults;
use Filament\GlobalSearch\Providers\Contracts\GlobalSearchProvider;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use ReflectionProperty;
use Throwable;

class AutoGlobalSearchProvider implements GlobalSearchProvider
{
    /**
     * @var array<class-string<Model>, array<int, string>>
     */
    private static array $cachedAttributes = [];

    private const PREFERRED_TITLE_COLUMNS = [
        'name',
        'title',
        'label',
        'key',
        'subject',
        'description',
        'email',
        'slug',
        'code',
    ];

    private const EXCLUDED_COLUMNS = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'secret',
        'token',
        'api_token',
    ];

    private const SEARCHABLE_COLUMN_TYPES = [
        'varchar',
        'char',
        'string',
        'text',
        'tinytext',
        'mediumtext',
        'longtext',
        'citext',
        'nvarchar',
        'nchar',
    ];

    public function getResults(string $query): ?GlobalSearchResults
    {
        $builder = GlobalSearchResults::make();

        $resources = Filament::getResources();

        usort(
            $resources,
            fn (string $a, string $b): int => ($a::getGlobalSearchSort() ?? 0) <=> ($b::getGlobalSearchSort() ?? 0),
        );

        foreach ($resources as $resource) {
            if ($resource::canGloballySearch()) {
                $resourceResults = $resource::getGlobalSearchResults($query);
            } else {
                $resourceResults = $this->getFallbackResults($resource, $query);
            }

            if ($resourceResults->isEmpty()) {
                continue;
            }

            $builder->category($resource::getPluralModelLabel(), $resourceResults);
        }

        return $builder;
    }

    /**
     * @param  class-string<\Filament\Resources\Resource>  $resource
     */
    private function getFallbackResults(string $resource, string $search): Collection
    {
        if (! $this->isResourceSearchable($resource) || ! $resource::canAccess()) {
            return collect();
        }

        $attributes = self::resolveSearchableAttributes($resource::getModel());

        if ($attributes === []) {
            return collect();
        }

        $query = $resource::getGlobalSearchEloquentQuery();

        $this->applyAttributeConstraints($query, $attributes, $search);

        return $query
            ->limit($resource::getGlobalSearchResultsLimit())
            ->get()
            ->map(function (Model $record) use ($resource, $attributes): ?GlobalSearchResult {
                $url = $resource::getGlobalSearchResultUrl($record);

                if (blank($url)) {
                    return null;
                }

                $title = $resource::hasRecordTitle()
                    ? $resource::getGlobalSearchResultTitle($record)
                    : self::resolveRecordTitle($record, $attributes, $resource::getModelLabel());

                return new GlobalSearchResult(
                    title: $title,
                    url: $url,
                    details: $resource::getGlobalSearchResultDetails($record),
                    actions: array_map(
                        fn (Action $action) => $action->hasRecord() ? $action : $action->record($record),
                        $resource::getGlobalSearchResultActions($record),
                    ),
                );
            })
            ->filter();
    }

    /**
     * @param  class-string<\Filament\Resources\Resource>  $resource
     */
    private function isResourceSearchable(string $resource): bool
    {
        try {
            $property = new ReflectionProperty($resource, 'isGloballySearchable');
            $property->setAccessible(true);

            return (bool) $property->getValue();
        } catch (Throwable) {
            return true;
        }
    }

    /**
     * @param  array<int, string>  $attributes
     */
    private function applyAttributeConstraints(Builder $query, array $attributes, string $search): void
    {
        $search = mb_substr(trim($search), 0, 1000, 'UTF-8');

        if ($search === '') {
            return;
        }

        $searchWords = array_filter(
            str_getcsv(preg_replace('/(\s|\x{3164}|\x{1160})+/u', ' ', $search), separator: ' ', escape: '\\'),
            fn ($word): bool => filled($word),
        );

        if (count($searchWords) > 50) {
            $searchWords = [$search];
        }

        foreach ($searchWords as $searchWord) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower(trim($searchWord), 'UTF-8'));

            $query->where(function (Builder $query) use ($attributes, $escaped): void {
                foreach ($attributes as $index => $attribute) {
                    $clause = $index === 0 ? 'whereRaw' : 'orWhereRaw';
                    $qualifiedColumn = $query->qualifyColumn($attribute);
                    $query->{$clause}("LOWER({$qualifiedColumn}) LIKE ?", ["%{$escaped}%"]);
                }
            });
        }
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @return array<int, string>
     */
    public static function resolveSearchableAttributes(string $modelClass): array
    {
        if (isset(self::$cachedAttributes[$modelClass])) {
            return self::$cachedAttributes[$modelClass];
        }

        try {
            /** @var Model $model */
            $model = new $modelClass;
            $columns = $model->getConnection()->getSchemaBuilder()->getColumns($model->getTable());

            $stringColumns = [];
            foreach ($columns as $column) {
                $name = $column['name'] ?? null;
                $typeName = strtolower((string) ($column['type_name'] ?? ''));

                if (! $name || in_array($name, self::EXCLUDED_COLUMNS, true)) {
                    continue;
                }

                if (in_array($typeName, self::SEARCHABLE_COLUMN_TYPES, true)) {
                    $stringColumns[] = $name;
                }
            }

            if ($stringColumns !== []) {
                usort($stringColumns, function (string $a, string $b): int {
                    $aIndex = array_search($a, self::PREFERRED_TITLE_COLUMNS, true);
                    $bIndex = array_search($b, self::PREFERRED_TITLE_COLUMNS, true);

                    $aRank = $aIndex === false ? PHP_INT_MAX : $aIndex;
                    $bRank = $bIndex === false ? PHP_INT_MAX : $bIndex;

                    return $aRank <=> $bRank;
                });

                return self::$cachedAttributes[$modelClass] = $stringColumns;
            }

            $fillable = array_values(array_diff($model->getFillable(), $model->getHidden(), self::EXCLUDED_COLUMNS));

            return self::$cachedAttributes[$modelClass] = $fillable;
        } catch (Throwable) {
            return self::$cachedAttributes[$modelClass] = [];
        }
    }

    /**
     * @param  array<int, string>  $attributes
     */
    public static function resolveRecordTitle(Model $record, array $attributes, string $fallbackLabel): string
    {
        $ordered = array_values(array_unique(array_merge(
            array_intersect(self::PREFERRED_TITLE_COLUMNS, $attributes),
            $attributes,
        )));

        foreach ($ordered as $attribute) {
            $value = $record->getAttribute($attribute);

            if (is_string($value) && $value !== '') {
                return $value;
            }

            if (is_numeric($value)) {
                return (string) $value;
            }
        }

        return "{$fallbackLabel} #{$record->getKey()}";
    }
}
