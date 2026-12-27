<?php

namespace App\Providers;

use App\Filament\GlobalSearch\AutoGlobalSearchProvider;
use App\Http\Middleware\EnsureFilamentUserHasRole;
use App\Models\Setting;
use BezhanSalleh\LanguageSwitch\LanguageSwitch;
use Closure;
use Filament\FontProviders\GoogleFontProvider;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\Table;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class FilamentServiceProvider extends PanelProvider
{
    public function boot(): void
    {
        $this->configureLanguageSwitch();
        $this->configureTables();
        $this->configureForms();
        $this->registerRenderHooks();
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->spa(hasPrefetching: true)
            ->spaUrlExceptions(['files*'])
            ->unsavedChangesAlerts()
            ->strictAuthorization()
            ->databaseTransactions()
            ->profile(isSimple: false)
            ->databaseNotifications()
            ->globalSearch(AutoGlobalSearchProvider::class)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearchDebounce('750ms')
            ->font('Cairo', provider: GoogleFontProvider::class)
            ->brandName(config('app.name'))
            ->brandLogo($this->settingUrl('logo', 'logo.png'))
            ->darkModeBrandLogo($this->settingUrl('logo', 'logo.png'))
            ->favicon($this->settingUrl('favicon', 'favicon.ico'))
            ->brandLogoHeight(fn () => request()->routeIs('filament.admin.auth.login') ? '4rem' : '2rem')
            ->colors([
                'primary' => Color::{config('filament.color')},
                'secondary' => Color::Indigo,
                'danger' => Color::Rose,
                'success' => Color::Emerald,
                'warning' => Color::Orange,
                'info' => Color::Sky,
                // 'gray' => Color::Slate,
                'gray' => [
                    50 => '252, 250, 242',   // Light theme main background
                    100 => '247, 243, 228',  // Light theme secondary background/cards
                    200 => '237, 230, 204',
                    300 => '218, 208, 172',
                    400 => '176, 164, 122',
                    500 => '136, 125, 88',
                    600 => '106, 97, 66',
                    700 => '82, 75, 50',
                    800 => '56, 51, 33',
                    900 => '15, 23, 25',     // Dark theme secondary background/cards
                    950 => '10, 16, 22',     // Dark theme main background
                ],

            ])
            ->maxContentWidth(Width::Full)
            ->sidebarWidth('16rem')
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(app_path('Filament/Resources'), app()->getNamespace().'Filament\\Resources')
            ->discoverWidgets(app_path('Filament/Widgets'), app()->getNamespace().'Filament\\Widgets')
            ->discoverPages(app_path('Filament/Pages'), app()->getNamespace().'Filament\\Pages')
            ->navigationGroups([
                NavigationGroup::make()->label(fn () => __('Geography')),
                NavigationGroup::make()->label(fn () => __('Administration')),
                NavigationGroup::make()->label(fn () => __('Security')),
                NavigationGroup::make()->label(fn () => __('Settings')),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->renderHook(
                PanelsRenderHook::TOPBAR_LOGO_AFTER,
                fn () => $this->appName()
            )
            ->authMiddleware([
                Authenticate::class,
                EnsureFilamentUserHasRole::class,
            ]);
    }

    private function configureLanguageSwitch(): void
    {
        LanguageSwitch::configureUsing(function (LanguageSwitch $switch): void {
            $switch
                ->locales(['ar', 'fr', 'en'])
                ->renderHook(PanelsRenderHook::USER_MENU_PROFILE_AFTER);
        });
    }

    private function configureTables(): void
    {
        Table::configureUsing(function (Table $table): void {
            $isArabic = app()->getLocale() === 'ar';

            $table
                ->defaultNumberLocale(fn (): ?string => str_starts_with(app()->getLocale(), 'ar') ? 'en' : null)
                ->defaultDateDisplayFormat($isArabic ? "d M\u{200E} Y" : 'd M Y')
                ->defaultDateTimeDisplayFormat($isArabic ? "d M\u{200E} Y H:i" : 'd M Y H:i')
                ->paginationPageOptions([10, 20, 30, 50, 100, 'all'])
                ->defaultPaginationPageOption(10);
        });
    }

    private function configureForms(): void
    {
        DatePicker::configureUsing(function (DatePicker $datePicker): void {
            $datePicker->displayFormat('d M Y')->native(false);
        });

        DateTimePicker::configureUsing(function (DateTimePicker $dateTimePicker): void {
            $dateTimePicker->displayFormat('d M Y H:i')->native(false);
        });

        Select::configureUsing(function (Select $select): void {
            $select->forceSearchCaseInsensitive();
        });
    }

    private function registerRenderHooks(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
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
    }

    private function settingUrl(string $key, string $fallback): Closure
    {
        return function () use ($key, $fallback): string {
            $path = cache()->rememberForever(
                "setting.{$key}",
                fn () => Setting::where('key', $key)->value('value'),
            );

            return $path ? url("/storage/{$path}") : asset($fallback);
        };
    }

    private function appName(): HtmlString
    {
        $appname = config('app.name');

        return new HtmlString(
            '<span class="ml-4 font-bold text-primary-600 dark:text-primary-400" style="font-size: 16pt;">'
            .e($appname)
            .'</span>'
        );
    }
}
