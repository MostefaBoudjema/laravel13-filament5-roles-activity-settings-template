<?php

namespace Tests\Feature;

use App\Filament\GlobalSearch\AutoGlobalSearchProvider;
use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use App\Filament\Resources\BaseResource;
use App\Filament\Resources\Permissions\PermissionResource;
use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Settings\SettingResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Setting;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $role = Role::firstOrCreate(['name' => 'super-admin']);
        $permissions = collect([
            'view_any_user',
            'view_user',
            'view_any_role',
            'view_role',
            'view_any_permission',
            'view_permission',
            'view_page_settings',
            'view_setting',
            'update_setting',
            'view_any_activity_log',
            'view_activity_log',
        ])->map(fn (string $name) => Permission::firstOrCreate(['name' => $name]));

        $this->admin = User::factory()->create([
            'name' => 'Global Search Admin',
            'email' => 'search-admin@example.com',
            'password' => bcrypt('password'),
        ]);
        $this->admin->assignRole($role);
        $this->admin->givePermissionTo($permissions);

        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_panel_uses_auto_global_search_provider(): void
    {
        $provider = Filament::getCurrentOrDefaultPanel()->getGlobalSearchProvider();

        $this->assertInstanceOf(AutoGlobalSearchProvider::class, $provider);
    }

    public function test_all_existing_resources_are_globally_searchable(): void
    {
        $this->assertTrue(UserResource::canGloballySearch());
        $this->assertTrue(RoleResource::canGloballySearch());
        $this->assertTrue(PermissionResource::canGloballySearch());
        $this->assertTrue(SettingResource::canGloballySearch());
        $this->assertTrue(ActivityLogResource::canGloballySearch());
    }

    public function test_global_search_returns_results_across_all_existing_resources(): void
    {
        Role::firstOrCreate(['name' => 'search-target-role']);
        Permission::firstOrCreate(['name' => 'search_target_permission']);
        Setting::create(['key' => 'search_target_setting', 'value' => 'enabled', 'type' => 'text']);
        Activity::create([
            'log_name' => 'default',
            'description' => 'search-target-activity-log',
            'event' => 'created',
        ]);
        User::factory()->create([
            'name' => 'Search Target User',
            'email' => 'search-target-user@example.com',
        ]);

        $provider = Filament::getCurrentOrDefaultPanel()->getGlobalSearchProvider();
        $results = $provider->getResults('search');

        $categories = $results->getCategories();

        $this->assertArrayHasKey(UserResource::getPluralModelLabel(), $categories);
        $this->assertArrayHasKey(RoleResource::getPluralModelLabel(), $categories);
        $this->assertArrayHasKey(PermissionResource::getPluralModelLabel(), $categories);
        $this->assertArrayHasKey(SettingResource::getPluralModelLabel(), $categories);
        $this->assertArrayHasKey(ActivityLogResource::getPluralModelLabel(), $categories);
    }

    public function test_new_resource_extending_base_resource_without_record_title_is_automatically_searchable(): void
    {
        $this->assertTrue(NewBaseResourceWithoutTitle::canGloballySearch());
        $this->assertContains('name', NewBaseResourceWithoutTitle::getGloballySearchableAttributes());
        $this->assertContains('email', NewBaseResourceWithoutTitle::getGloballySearchableAttributes());

        $title = NewBaseResourceWithoutTitle::getGlobalSearchResultTitle($this->admin);
        $this->assertSame('Global Search Admin', $title);
    }

    public function test_new_resource_extending_filament_resource_without_record_title_is_searched_by_provider(): void
    {
        $panel = Filament::getCurrentOrDefaultPanel();
        $panel->resources([NewPlainResourceWithoutTitle::class]);

        $provider = $panel->getGlobalSearchProvider();
        $results = $provider->getResults('search-admin@example.com');

        $categories = $results->getCategories();
        $this->assertArrayHasKey(NewPlainResourceWithoutTitle::getPluralModelLabel(), $categories);
        $this->assertSame('Global Search Admin', $categories[NewPlainResourceWithoutTitle::getPluralModelLabel()]->first()->title);
    }

    public function test_resource_that_opts_out_of_global_search_is_excluded(): void
    {
        $panel = Filament::getCurrentOrDefaultPanel();
        $panel->resources([OptedOutResource::class]);

        $provider = $panel->getGlobalSearchProvider();
        $results = $provider->getResults('Global Search Admin');

        $this->assertArrayNotHasKey(OptedOutResource::getPluralModelLabel(), $results->getCategories());
    }
}

class NewBaseResourceWithoutTitle extends BaseResource
{
    protected static ?string $model = User::class;

    public static function getPluralModelLabel(): string
    {
        return 'New Base Users';
    }

    public static function getGlobalSearchResultUrl(\Illuminate\Database\Eloquent\Model $record): ?string
    {
        return '/admin/users/' . $record->getKey() . '/edit';
    }
}

class NewPlainResourceWithoutTitle extends Resource
{
    protected static ?string $model = User::class;

    public static function getPluralModelLabel(): string
    {
        return 'New Plain Users';
    }

    public static function getGlobalSearchResultUrl(\Illuminate\Database\Eloquent\Model $record): ?string
    {
        return '/admin/users/' . $record->getKey() . '/edit';
    }
}

class OptedOutResource extends Resource
{
    protected static ?string $model = User::class;

    protected static bool $isGloballySearchable = false;

    public static function getPluralModelLabel(): string
    {
        return 'Opted Out Users';
    }

    public static function getGlobalSearchResultUrl(\Illuminate\Database\Eloquent\Model $record): ?string
    {
        return '/admin/users/' . $record->getKey() . '/edit';
    }
}
