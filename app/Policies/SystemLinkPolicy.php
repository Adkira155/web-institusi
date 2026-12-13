<?php

namespace App\Policies;

use App\Models\SystemLink;
use App\Models\User;

class SystemLinkPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('tautansistem.lihat');
    }

    public function view(User $user, SystemLink $systemLink): bool
    {
        return $user->can('tautansistem.lihat');
    }

    public function create(User $user): bool
    {
        return $user->can('tautansistem.tambah');
    }

    public function update(User $user, SystemLink $systemLink): bool
    {
        return $user->can('tautansistem.ubah');
    }

    public function delete(User $user, SystemLink $systemLink): bool
    {
        return $user->can('tautansistem.hapus');
    }
}
