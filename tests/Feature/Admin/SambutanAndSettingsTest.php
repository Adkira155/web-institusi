<?php

namespace Tests\Feature\Admin;

use App\Models\LeaderMessage;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class SambutanAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $adminKonten;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'sambutan.lihat',
            'sambutan.ubah',
            'pengaturan.lihat',
            'pengaturan.ubah',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $superAdminRole = Role::findOrCreate('super_admin', 'web');
        $adminKontenRole = Role::findOrCreate('admin_konten', 'web');
        $editorRole = Role::findOrCreate('editor', 'web');

        $superAdminRole->syncPermissions($permissions);
        $adminKontenRole->syncPermissions(['sambutan.lihat', 'sambutan.ubah']);
        $editorRole->syncPermissions([]);

        $this->superAdmin = User::factory()->create(['name' => 'Super Admin']);
        $this->superAdmin->assignRole('super_admin');

        $this->adminKonten = User::factory()->create(['name' => 'Admin Konten']);
        $this->adminKonten->assignRole('admin_konten');

        $this->editor = User::factory()->create(['name' => 'Editor']);
        $this->editor->assignRole('editor');
    }

    public function test_admin_konten_dapat_memperbarui_sambutan_dan_hanya_satu_yang_aktif(): void
    {
        Storage::fake('public');

        $aktif = LeaderMessage::query()->create([
            'name' => 'Prof. Ahmad Fauzi',
            'position' => 'Rektor',
            'photo' => 'images/placeholder/leader.svg',
            'content' => 'Sambutan pertama.',
            'is_active' => true,
        ]);

        $lain = LeaderMessage::query()->create([
            'name' => 'Dr. Siti Rahmawati',
            'position' => 'Wakil Rektor',
            'photo' => 'images/placeholder/leader.svg',
            'content' => 'Sambutan kedua.',
            'is_active' => true,
        ]);

        $this->actingAs($this->adminKonten)
            ->get(route('admin.sambutan.edit'))
            ->assertOk()
            ->assertSee('Prof. Ahmad Fauzi')
            ->assertSee('Foto saat ini');

        $foto = UploadedFile::fake()->image('pimpinan.jpg', 600, 800);

        $this->actingAs($this->adminKonten)
            ->put(route('admin.sambutan.update'), [
                'name' => 'Prof. Ahmad Fauzi, M.Si.',
                'position' => 'Rektor',
                'content' => 'Sambutan yang diperbarui.',
                'photo' => $foto,
            ])
            ->assertRedirect(route('admin.sambutan.edit'))
            ->assertSessionHas('success', 'Sambutan pimpinan berhasil diperbarui.');

        $aktif->refresh();
        $lain->refresh();

        $this->assertSame('Prof. Ahmad Fauzi, M.Si.', $aktif->name);
        $this->assertTrue($aktif->is_active);
        $this->assertFalse($lain->is_active);
        $this->assertNotNull($aktif->photo);
        Storage::disk('public')->assertExists($aktif->photo);
    }

    public function test_editor_tidak_bisa_mengakses_sambutan(): void
    {
        $this->actingAs($this->editor)
            ->get(route('admin.sambutan.edit'))
            ->assertForbidden();
    }

    public function test_super_admin_dapat_memperbarui_pengaturan_dan_tema_tampil_di_publik(): void
    {
        Storage::fake('public');

        $siteSetting = SiteSetting::query()->create([
            'institution_name' => 'Institut Karya Bangsa',
            'logo' => 'images/placeholder/logo.svg',
            'primary_color' => '#2456A0',
            'accent_color' => '#F5D98B',
        ]);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.pengaturan.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Situs')
            ->assertSee('Logo saat ini')
            ->assertSee('Warna Tema');

        $logo = UploadedFile::fake()->image('logo.png', 200, 200);

        $this->actingAs($this->superAdmin)
            ->put(route('admin.pengaturan.update'), [
                'institution_name' => 'Institut Karya Bangsa Baru',
                'abbreviation' => 'IKB',
                'tagline' => 'Tagline baru',
                'logo' => $logo,
                'address' => 'Jl. Merdeka No. 1',
                'phone' => '(022) 123-4567',
                'email' => 'info@ikb.ac.id',
                'service_hours' => 'Senin - Jumat',
                'facebook' => 'https://facebook.com/ikb',
                'instagram' => 'https://instagram.com/ikb',
                'youtube' => 'https://youtube.com/@ikb',
                'footer_text' => 'Teks footer baru.',
                'primary_color' => '#112233',
                'accent_color' => '#AABBCC',
            ])
            ->assertRedirect(route('admin.pengaturan.edit'))
            ->assertSessionHas('success', 'Pengaturan situs berhasil diperbarui.');

        $siteSetting->refresh();

        $this->assertSame('Institut Karya Bangsa Baru', $siteSetting->institution_name);
        $this->assertSame('#112233', $siteSetting->primary_color);
        $this->assertSame('#AABBCC', $siteSetting->accent_color);
        $this->assertNotNull($siteSetting->logo);
        Storage::disk('public')->assertExists($siteSetting->logo);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('--color-primary: #112233;', false)
            ->assertSee('--color-gold: #AABBCC;', false);
    }

    public function test_pengaturan_hanya_untuk_super_admin(): void
    {
        SiteSetting::query()->create([
            'institution_name' => 'Institut Karya Bangsa',
        ]);

        $this->actingAs($this->adminKonten)
            ->get(route('admin.pengaturan.edit'))
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->get(route('admin.pengaturan.edit'))
            ->assertForbidden();
    }
}
