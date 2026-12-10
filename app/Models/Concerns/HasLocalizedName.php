<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait HasLocalizedName
{
    /**
     * Resolve the localized name from the JSON/array `name` attribute for the active locale.
     */
    public function getLocalizedName(?string $locale = null): string
    {
        $names = is_array($this->name)
            ? $this->name
            : json_decode((string) $this->name, true);

        if (! is_array($names) || $names === []) {
            return (string) ($this->name ?? '');
        }

        $locale ??= app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');

        foreach ([$locale, $fallback, 'fr', 'en', 'ar'] as $key) {
            if (! empty($names[$key])) {
                return (string) $names[$key];
            }
        }

        return (string) (reset($names) ?: '');
    }

    /**
     * Scope a query to match the localized JSON `name` attribute case-insensitively across locales.
     */
    public function scopeWhereLocalizedNameLike(Builder $query, string $search, string $boolean = 'and'): Builder
    {
        $search = trim($search);

        if ($search === '') {
            return $query;
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], mb_strtolower($search, 'UTF-8'));
        $pattern = "%{$escaped}%";
        $locales = self::localizedNameSearchLocales();
        $driver = $query->getConnection()->getDriverName();
        $qualifiedColumn = $query->qualifyColumn('name');
        $method = strtolower($boolean) === 'or' ? 'orWhere' : 'where';

        return $query->{$method}(function (Builder $subQuery) use ($locales, $driver, $qualifiedColumn, $pattern): void {
            foreach ($locales as $index => $locale) {
                $clause = $index === 0 ? 'whereRaw' : 'orWhereRaw';

                match ($driver) {
                    'mysql', 'mariadb' => $subQuery->{$clause}(
                        "LOWER(JSON_UNQUOTE(JSON_EXTRACT({$qualifiedColumn}, '$.{$locale}'))) LIKE ?",
                        [$pattern],
                    ),
                    'sqlite' => $subQuery->{$clause}(
                        "LOWER(json_extract({$qualifiedColumn}, '$.{$locale}')) LIKE ?",
                        [$pattern],
                    ),
                    'pgsql' => $subQuery->{$clause}(
                        "LOWER({$qualifiedColumn}->>'{$locale}') LIKE ?",
                        [$pattern],
                    ),
                    default => $subQuery->{$index === 0 ? 'where' : 'orWhere'}($qualifiedColumn, 'like', $pattern),
                };
            }
        });
    }

    /**
     * Convenience OR scope for matching the localized JSON `name` attribute.
     */
    public function scopeOrWhereLocalizedNameLike(Builder $query, string $search): Builder
    {
        return $this->scopeWhereLocalizedNameLike($query, $search, 'or');
    }

    /**
     * Scope a query to order by the active locale's JSON `name` value.
     */
    public function scopeOrderByLocalizedName(Builder $query, string $direction = 'asc'): Builder
    {
        $direction = strtolower($direction) === 'desc' ? 'desc' : 'asc';
        $locale = self::sanitizeLocaleKey(app()->getLocale()) ?? 'fr';
        $driver = $query->getConnection()->getDriverName();
        $qualifiedColumn = $query->qualifyColumn('name');

        return match ($driver) {
            'mysql', 'mariadb' => $query->orderByRaw(
                "LOWER(JSON_UNQUOTE(JSON_EXTRACT({$qualifiedColumn}, '$.{$locale}'))) {$direction}",
            ),
            'sqlite' => $query->orderByRaw(
                "LOWER(json_extract({$qualifiedColumn}, '$.{$locale}')) {$direction}",
            ),
            'pgsql' => $query->orderByRaw(
                "LOWER({$qualifiedColumn}->>'{$locale}') {$direction}",
            ),
            default => $query->orderBy($qualifiedColumn, $direction),
        };
    }

    /**
     * @return array<int, string>
     */
    private static function localizedNameSearchLocales(): array
    {
        $candidates = [
            app()->getLocale(),
            config('app.fallback_locale', 'en'),
            'fr',
            'en',
            'ar',
        ];

        $locales = [];
        foreach ($candidates as $candidate) {
            $sanitized = self::sanitizeLocaleKey($candidate);
            if ($sanitized !== null && ! in_array($sanitized, $locales, true)) {
                $locales[] = $sanitized;
            }
        }

        return $locales;
    }

    private static function sanitizeLocaleKey(mixed $locale): ?string
    {
        if (! is_string($locale) || $locale === '') {
            return null;
        }

        if (! preg_match('/^[a-zA-Z0-9_-]+$/', $locale)) {
            return null;
        }

        return $locale;
    }
}
