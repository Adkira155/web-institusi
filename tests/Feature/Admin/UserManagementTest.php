<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $superadmin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::findOrCreate('super_admin', 'web');
        Role::findOrCreate('admin_konten', 'web');
        Role::findOrCreate('editor', 'web');

        $this->superadmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.test',
        ]);
        $this->superadmin->assignRole('super_admin');
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('admin.pengguna.index'))
            ->assertRedirect(route('login'));
    }

    public function test_pengguna_tanpa_role_tidak_bisa_mengakses_manajemen_pengguna(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.pengguna.index'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error', 'Akun Anda tidak memiliki akses ke area admin.');
    }

    public function test_admin_konten_dan_editor_tidak_bisa_mengakses_manajemen_pengguna(): void
    {
        foreach (['admin_konten', 'editor'] as $role) {
            $actor = User::factory()->create();
            $actor->assignRole($role);
            $target = User::factory()->create();

            $this->actingAs($actor);

            $this->get(route('admin.pengguna.index'))->assertForbidden();
            $this->get(route('admin.pengguna.create'))->assertForbidden();
            $this->get(route('admin.pengguna.edit', $target))->assertForbidden();
            $this->post(route('admin.pengguna.store'), $this->payload())->assertForbidden();
            $this->put(route('admin.pengguna.update', $target), $this->payload())->assertForbidden();
            $this->delete(route('admin.pengguna.destroy', $target))->assertForbidden();
        }
    }

    public function test_super_admin_bisa_melihat_daftar_pengguna(): void
    {
        $response = $this->actingAs($this->superadmin)
            ->get(route('admin.pengguna.index'));

        $response->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee($this->superadmin->email)
            ->assertSee('Super Admin');
    }

    public function test_super_admin_bisa_membuka_form_tambah_pengguna(): void
    {
        $this->actingAs($this->superadmin)
            ->get(route('admin.pengguna.create'))
            ->assertOk()
            ->assertSee('Tambah Pengguna')
            ->assertSee('Super Admin');
    }

    public function test_super_admin_bisa_membuka_form_ubah_pengguna(): void
    {
        $target = User::factory()->create([
            'name' => 'Editor Contoh',
        ]);
        $target->assignRole('editor');

        $this->actingAs($this->superadmin)
            ->get(route('admin.pengguna.edit', $target))
            ->assertOk()
            ->assertSee('Ubah Pengguna')
            ->assertSee('Editor Contoh')
            ->assertSee('Super Admin')
            ->assertSee('Editor');
    }

    public function test_super_admin_bisa_menambahkan_pengguna(): void
    {
        $response = $this->actingAs($this->superadmin)
            ->post(route('admin.pengguna.store'), $this->payload([
                'name' => 'Admin Baru',
                'email' => 'admin.baru@example.test',
                'role' => 'admin_konten',
            ]));

        $response->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('success', 'Pengguna berhasil ditambahkan.');

        $user = User::query()->where('email', 'admin.baru@example.test')->firstOrFail();

        $this->assertSame('Admin Baru', $user->name);
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertTrue($user->hasRole('admin_konten'));
    }

    public function test_validasi_tambah_pengguna_berjalan(): void
    {
        $response = $this->actingAs($this->superadmin)
            ->from(route('admin.pengguna.create'))
            ->post(route('admin.pengguna.store'), [
                'name' => '',
                'email' => 'bukan-email',
                'password' => 'pendek',
                'password_confirmation' => 'beda',
                'role' => 'role-tidak-ada',
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('admin.pengguna.create'))
            ->assertSessionHasErrors(['name', 'email', 'password', 'role']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_email_pengguna_harus_unik(): void
    {
        User::factory()->create(['email' => 'sudah-dipakai@example.test']);

        $response = $this->actingAs($this->superadmin)
            ->from(route('admin.pengguna.create'))
            ->post(route('admin.pengguna.store'), $this->payload([
                'email' => 'sudah-dipakai@example.test',
            ]));

        $response->assertRedirect(route('admin.pengguna.create'))
            ->assertSessionHasErrors('email');
    }

    public function test_super_admin_bisa_mengubah_pengguna_tanpa_mengganti_kata_sandi(): void
    {
        $target = User::factory()->create([
            'name' => 'Editor Lama',
            'password' => Hash::make('password-lama'),
        ]);
        $target->assignRole('editor');
        $oldPassword = $target->password;

        $response = $this->actingAs($this->superadmin)
            ->put(route('admin.pengguna.update', $target), $this->payload([
                'name' => 'Admin Konten Baru',
                'email' => $target->email,
                'password' => '',
                'password_confirmation' => '',
                'role' => 'admin_konten',
                'is_active' => '0',
            ]));

        $response->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('success', 'Pengguna berhasil diperbarui.');

        $target->refresh();

        $this->assertSame('Admin Konten Baru', $target->name);
        $this->assertFalse($target->is_active);
        $this->assertSame($oldPassword, $target->password);
        $this->assertTrue($target->hasRole('admin_konten'));
        $this->assertFalse($target->hasRole('editor'));
    }

    public function test_super_admin_bisa_mengganti_kata_sandi_dan_mengaktifkan_pengguna(): void
    {
        $target = User::factory()->create([
            'password' => Hash::make('password-lama'),
            'is_active' => false,
        ]);
        $target->assignRole('editor');

        $response = $this->actingAs($this->superadmin)
            ->put(route('admin.pengguna.update', $target), $this->payload([
                'name' => $target->name,
                'email' => $target->email,
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
                'role' => 'editor',
                'is_active' => '1',
            ]));

        $response->assertRedirect(route('admin.pengguna.index'));

        $target->refresh();

        $this->assertTrue($target->is_active);
        $this->assertTrue(Hash::check('password-baru', $target->password));
    }

    public function test_super_admin_tidak_bisa_menonaktifkan_akun_sendiri(): void
    {
        $response = $this->actingAs($this->superadmin)
            ->put(route('admin.pengguna.update', $this->superadmin), $this->payload([
                'name' => $this->superadmin->name,
                'email' => $this->superadmin->email,
                'password' => '',
                'password_confirmation' => '',
                'role' => 'super_admin',
                'is_active' => '0',
            ]));

        $response->assertSessionHas('error', 'Anda tidak dapat menonaktifkan akun sendiri.');

        $this->assertTrue($this->superadmin->fresh()->is_active);
    }

    public function test_role_super_admin_terakhir_tidak_bisa_diubah(): void
    {
        $response = $this->actingAs($this->superadmin)
            ->put(route('admin.pengguna.update', $this->superadmin), $this->payload([
                'name' => $this->superadmin->name,
                'email' => $this->superadmin->email,
                'password' => '',
                'password_confirmation' => '',
                'role' => 'editor',
                'is_active' => '1',
            ]));

        $response->assertSessionHas('error', 'Role super_admin terakhir tidak dapat diubah.');

        $this->assertTrue($this->superadmin->fresh()->hasRole('super_admin'));
    }

    public function test_super_admin_tidak_bisa_menghapus_akun_sendiri(): void
    {
        $response = $this->actingAs($this->superadmin)
            ->delete(route('admin.pengguna.destroy', $this->superadmin));

        $response->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('error', 'Anda tidak dapat menghapus akun sendiri.');

        $this->assertDatabaseHas('users', ['id' => $this->superadmin->id]);
    }

    public function test_super_admin_bisa_menghapus_pengguna_lain(): void
    {
        $target = User::factory()->create();
        $target->assignRole('editor');

        $response = $this->actingAs($this->superadmin)
            ->delete(route('admin.pengguna.destroy', $target));

        $response->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('success', 'Pengguna berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_pencarian_pengguna_berdasarkan_nama_dan_email(): void
    {
        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
        ]);
        User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.test',
        ]);

        $this->actingAs($this->superadmin)
            ->get(route('admin.pengguna.index', ['q' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah');

        $this->actingAs($this->superadmin)
            ->get(route('admin.pengguna.index', ['q' => 'siti@example.test']))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertDontSee('Budi Santoso');
    }

    public function test_daftar_pengguna_memakai_paginasi(): void
    {
        foreach (range(1, 11) as $index) {
            User::factory()->create([
                'name' => sprintf('Pengguna %02d', $index),
                'email' => "pengguna{$index}@example.test",
            ]);
        }

        $response = $this->actingAs($this->superadmin)
            ->get(route('admin.pengguna.index'));

        $response->assertOk();

        $users = $response->viewData('users');

        $this->assertCount(10, $users->items());
        $this->assertTrue($users->hasMorePages());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Pengguna Baru',
            'email' => 'pengguna.baru@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'editor',
            'is_active' => '1',
        ], $overrides);
    }
}
