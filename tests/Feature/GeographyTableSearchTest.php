<?php

namespace Tests\Feature;

use App\Filament\Resources\Communes\Pages\ListCommunes;
use App\Filament\Resources\Dairas\Pages\ListDairas;
use App\Filament\Resources\Wilayas\Pages\ListWilayas;
use App\Models\Commune;
use App\Models\Daira;
use App\Models\User;
use App\Models\Wilaya;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class GeographyTableSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $role = Role::firstOrCreate(['name' => 'super-admin']);
        $permissions = collect([
            'view_any_wilaya',
            'view_wilaya',
            'view_any_daira',
            'view_daira',
            'view_any_commune',
            'view_commune',
        ])->map(fn (string $name) => Permission::firstOrCreate(['name' => $name]));

        $admin = User::factory()->create();
        $admin->assignRole($role);
        $admin->givePermissionTo($permissions);

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_wilayas_table_searches_by_localized_name_without_matching_json_keys(): void
    {
        $adrar = Wilaya::create([
            'code' => '01',
            'name' => ['fr' => 'Adrar', 'en' => 'Adrar', 'ar' => 'أدرار'],
        ]);
        $bejaia = Wilaya::create([
            'code' => '06',
            'name' => ['fr' => 'Béjaïa', 'en' => 'Bejaia', 'ar' => 'بجاية'],
        ]);

        Livewire::test(ListWilayas::class)
            ->searchTable('adrar')
            ->assertCanSeeTableRecords([$adrar])
            ->assertCanNotSeeTableRecords([$bejaia])
            ->searchTable('بجاية')
            ->assertCanSeeTableRecords([$bejaia])
            ->assertCanNotSeeTableRecords([$adrar])
            ->searchTable('fr')
            ->assertCanNotSeeTableRecords([$adrar, $bejaia]);
    }

    public function test_dairas_table_searches_by_localized_name(): void
    {
        $wilaya = Wilaya::create([
            'code' => '01',
            'name' => ['fr' => 'Adrar', 'en' => 'Adrar', 'ar' => 'أدرار'],
        ]);
        $aoulef = Daira::create([
            'wilaya_id' => $wilaya->id,
            'code' => '0101',
            'name' => ['fr' => 'Aoulef', 'en' => 'Aoulef', 'ar' => 'أولف'],
        ]);
        $regggane = Daira::create([
            'wilaya_id' => $wilaya->id,
            'code' => '0102',
            'name' => ['fr' => 'Reggane', 'en' => 'Reggane', 'ar' => 'رقان'],
        ]);

        Livewire::test(ListDairas::class)
            ->searchTable('regg')
            ->assertCanSeeTableRecords([$regggane])
            ->assertCanNotSeeTableRecords([$aoulef])
            ->searchTable('أولف')
            ->assertCanSeeTableRecords([$aoulef])
            ->assertCanNotSeeTableRecords([$regggane]);
    }

    public function test_communes_table_searches_by_localized_name(): void
    {
        $wilaya = Wilaya::create([
            'code' => '01',
            'name' => ['fr' => 'Adrar', 'en' => 'Adrar', 'ar' => 'أدرار'],
        ]);
        $daira = Daira::create([
            'wilaya_id' => $wilaya->id,
            'code' => '0101',
            'name' => ['fr' => 'Aoulef', 'en' => 'Aoulef', 'ar' => 'أولف'],
        ]);
        $timokten = Commune::create([
            'daira_id' => $daira->id,
            'code' => '01001',
            'name' => ['fr' => 'Timokten', 'en' => 'Timokten', 'ar' => 'تيمقتن'],
            'price' => 500,
            'duration' => 2,
        ]);
        $tit = Commune::create([
            'daira_id' => $daira->id,
            'code' => '01002',
            'name' => ['fr' => 'Tit', 'en' => 'Tit', 'ar' => 'تيط'],
            'price' => 500,
            'duration' => 2,
        ]);

        Livewire::test(ListCommunes::class)
            ->searchTable('timok')
            ->assertCanSeeTableRecords([$timokten])
            ->assertCanNotSeeTableRecords([$tit])
            ->searchTable('تيط')
            ->assertCanSeeTableRecords([$tit])
            ->assertCanNotSeeTableRecords([$timokten]);
    }
}
