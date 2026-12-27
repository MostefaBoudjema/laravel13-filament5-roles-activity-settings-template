<?php

namespace App\Providers;

use Carbon\Translator;
use App\Models\User;
use App\Policies\ActivityPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\RolePolicy;
use BezhanSalleh\LanguageSwitch\LanguageSwitch;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Lang;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Router $router): void
    {
        $router->aliasMiddleware('role', RoleMiddleware::class);
        $router->aliasMiddleware('permission', PermissionMiddleware::class);
        $router->aliasMiddleware('role_or_permission', RoleOrPermissionMiddleware::class);

        // Super-admin bypasses all permission checks
        Gate::before(function (User $user, string $ability) {
            return $user->hasRole('super-a') ? true : null;
        });

        // Register policies for Spatie models (not auto-discovered)
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);
        Gate::policy(Activity::class, ActivityPolicy::class);

        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch
                ->locales(['ar', 'fr', 'en'])
                ->renderHook(\Filament\View\PanelsRenderHook::USER_MENU_PROFILE_AFTER);
        });

        Table::configureUsing(function (Table $table): void {
            $isArabic = app()->getLocale() === 'ar';

            $table
                ->defaultNumberLocale(fn (): ?string => str_starts_with(app()->getLocale(), 'ar') ? 'en' : null)
                ->defaultDateDisplayFormat($isArabic ? "d M\u{200E} Y" : 'd M Y')
                ->defaultDateTimeDisplayFormat($isArabic ? "d M\u{200E} Y H:i" : 'd M Y H:i')
                ->paginationPageOptions([10, 20, 30, 50, 100, 'all'])
                ->defaultPaginationPageOption(10);
        });

        \Filament\Forms\Components\DatePicker::configureUsing(function (\Filament\Forms\Components\DatePicker $datePicker): void {
            $datePicker->displayFormat('d M Y')->native(false);
        });

        \Filament\Forms\Components\DateTimePicker::configureUsing(function (\Filament\Forms\Components\DateTimePicker $dateTimePicker): void {
            $dateTimePicker->displayFormat('d M Y H:i')->native(false);
        });

        \Filament\Forms\Components\Select::configureUsing(function (\Filament\Forms\Components\Select $select): void {
            $select->forceSearchCaseInsensitive();
        });

        \Filament\Support\Facades\FilamentView::registerRenderHook(
            \Filament\View\PanelsRenderHook::HEAD_END,
            function (): string {
                if (app()->getLocale() === 'ar' && __('filament-panels::layout.direction') === 'ltr') {
                    return <<<'HTML'
                    <style>
                        .fi-input-wrp-suffix {
                            order: -1;
                            border-inline-start-width: 0 !important;
                            border-inline-end-width: 1px;
                        }

                        .fi-ta-text-item,
                        .fi-ta-header-cell {
                            direction: rtl;
                        }
                    </style>
                    HTML;
                }

                return '';
            },
        );
        Lang::handleMissingKeysUsing(function (string $key, array $replacements, string $locale) {
            // Silently return the key as-is (Laravel default behavior) — no log spam
            return null;
        });

        
        $arabicMonths = [
            'جانفي', 'فيفري', 'مارس', 'أفريل', 'ماي', 'جوان',
            'جويلية', 'أوت', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر',
        ];

        $arabicTranslations = [
            'months' => $arabicMonths,
            'months_short' => $arabicMonths,
            'months_standalone' => $arabicMonths,
        ];

        Translator::get('ar')->setTranslations($arabicTranslations);

        $currentCarbonLocale = \Illuminate\Support\Carbon::getLocale();
        \Illuminate\Support\Carbon::setLocale('ar');
        \Illuminate\Support\Carbon::getTranslator()->setTranslations($arabicTranslations);
        \Illuminate\Support\Carbon::setLocale($currentCarbonLocale);

    }
}
