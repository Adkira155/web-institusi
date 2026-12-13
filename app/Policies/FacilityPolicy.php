<?php

namespace App\Policies;

use App\Models\Facility;
use App\Models\User;

class FacilityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('fasilitas.lihat');
    }

    public function view(User $user, Facility $facility): bool
    {
        return $user->can('fasilitas.lihat');
    }

    public function create(User $user): bool
    {
        return $user->can('fasilitas.tambah');
    }

    public function update(User $user, Facility $facility): bool
    {
        return $user->can('fasilitas.ubah');
    }

    public function delete(User $user, Facility $facility): bool
    {
        return $user->can('fasilitas.hapus');
    }
}
