<?php

namespace App\Policies;

use App\Models\SiteSetting;
use App\Models\User;

class SiteSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('super_admin') && $user->can('pengaturan.lihat');
    }

    public function view(User $user, SiteSetting $siteSetting): bool
    {
        return $user->hasRole('super_admin') && $user->can('pengaturan.lihat');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('super_admin') && $user->can('pengaturan.tambah');
    }

    public function update(User $user, SiteSetting $siteSetting): bool
    {
        return $user->hasRole('super_admin') && $user->can('pengaturan.ubah');
    }

    public function delete(User $user, SiteSetting $siteSetting): bool
    {
        return $user->hasRole('super_admin') && $user->can('pengaturan.hapus');
    }
}
