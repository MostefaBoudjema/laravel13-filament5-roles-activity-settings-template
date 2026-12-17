<?php

namespace App\Filament\Resources\Roles\Schemas;

use App\Filament\Forms\Components\PermissionMatrix;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        $groupedPermissions = Permission::query()
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $permission) => static::extractGroupKey($permission->name))
            ->sortByDesc(fn ($permissions) => $permissions->count());

        $fieldNames = [];

        $sections = $groupedPermissions
            ->map(function ($permissions, string $groupKey) use (&$fieldNames) {
                $options = $permissions
                    ->mapWithKeys(fn (Permission $permission) => [
                        $permission->id => static::formatPermissionLabel($permission->name, $groupKey),
                    ])
                    ->all();

                $optionIds = array_keys($options);
                $fieldName = 'permissions_' . Str::slug($groupKey, '_');
                $fieldNames[] = $fieldName;

                return Section::make(Str::headline($groupKey))
                    ->compact()
                    ->schema([
                        CheckboxList::make($fieldName)
                            ->hiddenLabel()
                            ->options($options)
                            ->columns(2)
                            ->afterStateHydrated(function (CheckboxList $component, ?Model $record) use ($optionIds) {
                                if (! $record) {
                                    return;
                                }

                                // Load permissions once per record to avoid N+1 queries across sections
                                $assignedIds = $record->loadMissing('permissions:id')
                                    ->permissions
                                    ->pluck('id')
                                    ->all();

                                $component->state(
                                    array_values(array_map('strval', array_intersect($assignedIds, $optionIds)))
                                );
                            })
                            ->dehydrated(false),
                    ]);
            })
            ->values()
            ->all();

        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('Role Name'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->columnSpanFull(),

                Tabs::make(__('Permissions'))
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make(__('Cards'))
                            ->schema([
                                Grid::make(3)
                                    ->schema($sections)
                                    ->columnSpanFull()
                                    ->saveRelationshipsUsing(function (Model $record, array $state) use ($fieldNames) {
                                        $selectedIds = collect($fieldNames)
                                            ->flatMap(fn (string $fieldName) => $state[$fieldName] ?? [])
                                            ->filter()
                                            ->map(fn ($id) => (int) $id)
                                            ->unique()
                                            ->values()
                                            ->all();

                                        if ($selectedIds !== []) {
                                            $record->permissions()->sync($selectedIds);
                                        }
                                    }),
                            ]),

                        Tab::make(__('Matrix'))
                            ->schema([
                                PermissionMatrix::make('permissions')
                                    ->hiddenLabel()
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }

    protected static function formatPermissionLabel(string $permissionName, string $groupKey): string
    {
        $normalizedName = (string) Str::of($permissionName)
            ->replace(['-', '_'], ' ')
            ->squish()
            ->lower();

        $normalizedGroup = (string) Str::of($groupKey)
            ->replace(['-', '_'], ' ')
            ->squish()
            ->lower();

        // Map canonical group keys back to their actual permission suffixes
        $suffixes = match ($groupKey) {
            'activity_log' => ['activity log', $normalizedGroup],
            'dashboard' => ['stats dashboard', 'dashboard', $normalizedGroup],
            default => array_values(array_unique(array_filter([
                $normalizedGroup,
                Str::singular($normalizedGroup),
                Str::plural($normalizedGroup),
            ]))),
        };

        $label = $normalizedName;

        foreach ($suffixes as $suffix) {
            if ($suffix !== '' && preg_match('/(?:^|\s)' . preg_quote($suffix, '/') . '$/', $label)) {
                $label = trim((string) preg_replace('/(?:\s|^)' . preg_quote($suffix, '/') . '$/', '', $label));
                break;
            }
        }

        return Str::headline($label !== '' ? $label : $normalizedName);
    }

    protected static function extractGroupKey(string $permissionName): string
    {
        // Normalize underscores and hyphens to spaces for consistent parsing
        $normalized = (string) Str::of($permissionName)
            ->replace(['-', '_'], ' ')
            ->squish()
            ->lower();

        // Handle multi-word suffixes explicitly
        if (str_ends_with($normalized, 'activity log')) {
            return 'activity_log';
        }

        if (str_ends_with($normalized, 'stats dashboard')) {
            return 'dashboard';
        }

        // Strip common action prefixes so "export orders", "manage orders",
        // "place orders", "view orders", and "view page settings" group cleanly
        $withoutAction = preg_replace(
            '/^(view page|export|manage|place|view|create|edit|update|delete|restore|force delete)\s+/',
            '',
            $normalized
        );

        return $withoutAction ?: $normalized;
    }
}