<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use App\Models\News;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $adminKonten;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->superAdmin = User::query()->where('email', 'superadmin@contoh.test')->firstOrFail();
        $this->adminKonten = User::query()->where('email', 'admin@contoh.test')->firstOrFail();
        $this->editor = User::query()->where('email', 'editor@contoh.test')->firstOrFail();
    }

    public function test_login_admin_berhasil_dan_masuk_dasbor(): void
    {
        $response = $this->post('/login', [
            'email' => 'superadmin@contoh.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.dashboard', absolute: false));

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_guest_diarahkan_ke_login_saat_membuka_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_pengguna_tanpa_role_ditolak_403_di_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Akses Ditolak');
    }

    public function test_pengguna_nonaktif_ditolak_403_di_admin(): void
    {
        $this->editor->forceFill(['is_active' => false])->save();

        $this->actingAs($this->editor->fresh())
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Akses Ditolak');
    }

    public function test_editor_tidak_bisa_menghapus_atau_menerbitkan_berita(): void
    {
        $news = News::query()->create([
            'title' => 'Berita Editor',
            'slug' => 'berita-editor',
            'content' => 'Isi berita editor.',
            'status' => 'draft',
            'user_id' => $this->editor->id,
        ]);

        $this->actingAs($this->editor)
            ->delete(route('admin.berita.destroy', $news))
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->put(route('admin.berita.update', $news), [
                'title' => 'Berita Editor Diubah',
                'content' => 'Isi berita yang diubah.',
                'status' => 'published',
                'published_at' => '2026-12-14T09:00',
            ])
            ->assertRedirect(route('admin.berita.index'));

        $news->refresh();

        $this->assertSame('draft', $news->status);
        $this->assertNull($news->published_at);
    }

    public function test_editor_tidak_bisa_menghapus_atau_menerbitkan_pengumuman(): void
    {
        $announcement = Announcement::query()->create([
            'title' => 'Pengumuman Editor',
            'slug' => 'pengumuman-editor',
            'content' => 'Isi pengumuman editor.',
            'status' => 'draft',
            'user_id' => $this->editor->id,
        ]);

        $this->actingAs($this->editor)
            ->delete(route('admin.pengumuman.destroy', $announcement))
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->put(route('admin.pengumuman.update', $announcement), [
                'title' => 'Pengumuman Editor Diubah',
                'content' => 'Isi pengumuman yang diubah.',
                'status' => 'published',
                'published_at' => '2026-12-14T09:00',
                'expires_at' => '2026-12-30T09:00',
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $announcement->refresh();

        $this->assertSame('draft', $announcement->status);
        $this->assertNull($announcement->published_at);
        $this->assertNull($announcement->expires_at);
    }

    public function test_editor_mendapat_403_di_modul_lain(): void
    {
        $routes = [
            'admin.agenda.index',
            'admin.hero.index',
            'admin.fasilitas.index',
            'admin.testimoni.index',
            'admin.prodi.index',
            'admin.tautansistem.index',
            'admin.visimisi.index',
            'admin.sambutan.edit',
            'admin.role.index',
            'admin.pengguna.index',
            'admin.pengaturan.edit',
        ];

        foreach ($routes as $route) {
            $this->actingAs($this->editor)
                ->get(route($route))
                ->assertForbidden();
        }
    }

    public function test_admin_konten_tidak_bisa_membuka_pengguna_dan_pengaturan(): void
    {
        $this->actingAs($this->adminKonten)
            ->get(route('admin.pengguna.index'))
            ->assertForbidden();

        $this->actingAs($this->adminKonten)
            ->get(route('admin.pengaturan.edit'))
            ->assertForbidden();
    }

    public function test_super_admin_bisa_membuka_semua_modul_admin(): void
    {
        $routes = [
            'admin.dashboard',
            'admin.berita.index',
            'admin.pengumuman.index',
            'admin.agenda.index',
            'admin.hero.index',
            'admin.fasilitas.index',
            'admin.testimoni.index',
            'admin.prodi.index',
            'admin.tautansistem.index',
            'admin.visimisi.index',
            'admin.sambutan.edit',
            'admin.role.index',
            'admin.pengguna.index',
            'admin.pengaturan.edit',
        ];

        foreach ($routes as $route) {
            $this->actingAs($this->superAdmin)
                ->get(route($route))
                ->assertOk();
        }
    }
}
