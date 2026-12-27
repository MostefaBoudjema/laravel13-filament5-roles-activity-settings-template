<?php

namespace App\Providers;

use App\Models\User;
use App\Policies\ActivityPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\RolePolicy;
use Carbon\Translator;
use Illuminate\Routing\Router;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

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

        $currentCarbonLocale = Carbon::getLocale();
        Carbon::setLocale('ar');
        Carbon::getTranslator()->setTranslations($arabicTranslations);
        Carbon::setLocale($currentCarbonLocale);

    }
}
