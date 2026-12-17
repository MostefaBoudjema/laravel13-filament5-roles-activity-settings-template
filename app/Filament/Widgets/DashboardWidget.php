<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Settings\SettingResource;
use App\Models\Setting;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Illuminate\Support\HtmlString;

class DashboardWidget extends BaseWidget
{
    protected static ?int $sort = -2;

    protected function getStats(): array
    {
        return [
            $this->stat('Settings', Setting::class, SettingResource::class, 'heroicon-s-cog-6-tooth', 'primary'),
        ];
    }

private function stat(string $label, string $model, string $resource, string $icon, string $color): Stat
{
    $iconSvg = svg($icon, '', ['style' => 'width: 1.25rem; height: 1.25rem;'])->toHtml();

    $text = __($label);

    $coloredLabel = new HtmlString(
        "<span style=\"display: inline-flex; align-items: center; gap: 0.5rem; color: var(--{$color}-500); font-weight: 600;\">{$iconSvg}{$text}</span>"
    );

    return Stat::make($coloredLabel, $model::count())
        ->url($resource::getUrl('index'));
}
}

