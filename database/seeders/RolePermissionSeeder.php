<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    private const CONTENT_MODULES = [
        'berita',
        'pengumuman',
        'agenda',
        'hero',
        'sambutan',
        'visimisi',
        'prodi',
        'fasilitas',
        'testimoni',
        'tautansistem',
    ];

    private const ADMIN_MODULES = [
        'pengguna',
        'role',
        'pengaturan',
    ];

    private const ACTIONS = [
        'lihat',
        'tambah',
        'ubah',
        'hapus',
    ];

    private const PUBLISH_MODULES = [
        'berita',
        'pengumuman',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $contentPermissions = $this->buildContentPermissions();
        $adminPermissions = $this->buildAdminPermissions();
        $allPermissions = array_merge($contentPermissions, $adminPermissions);

        foreach ($allPermissions as $permission) {
            Permission::query()->firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $superAdmin = Role::query()->firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        $adminKonten = Role::query()->firstOrCreate([
            'name' => 'admin_konten',
            'guard_name' => 'web',
        ]);

        $editor = Role::query()->firstOrCreate([
            'name' => 'editor',
            'guard_name' => 'web',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $superAdmin->syncPermissions($allPermissions);
        $adminKonten->syncPermissions($contentPermissions);
        $editor->syncPermissions([
            'berita.lihat',
            'berita.tambah',
            'berita.ubah',
            'pengumuman.lihat',
            'pengumuman.tambah',
            'pengumuman.ubah',
        ]);

        $accounts = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@contoh.test',
                'role' => 'super_admin',
            ],
            [
                'name' => 'Admin Konten',
                'email' => 'admin@contoh.test',
                'role' => 'admin_konten',
            ],
            [
                'name' => 'Editor',
                'email' => 'editor@contoh.test',
                'role' => 'editor',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => 'password',
                    'is_active' => true,
                ]
            );

            if ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            $user->syncRoles([$account['role']]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * @return array<int, string>
     */
    private function buildContentPermissions(): array
    {
        $permissions = [];

        foreach (self::CONTENT_MODULES as $module) {
            foreach (self::ACTIONS as $action) {
                $permissions[] = "{$module}.{$action}";
            }

            if (in_array($module, self::PUBLISH_MODULES, true)) {
                $permissions[] = "{$module}.terbitkan";
            }
        }

        return $permissions;
    }

    /**
     * @return array<int, string>
     */
    private function buildAdminPermissions(): array
    {
        $permissions = [];

        foreach (self::ADMIN_MODULES as $module) {
            foreach (self::ACTIONS as $action) {
                $permissions[] = "{$module}.{$action}";
            }
        }

        return $permissions;
    }
}
