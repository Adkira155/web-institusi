<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VisionMission;

class VisionMissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('visimisi.lihat');
    }

    public function view(User $user, VisionMission $visionMission): bool
    {
        return $user->can('visimisi.lihat');
    }

    public function create(User $user): bool
    {
        return $user->can('visimisi.tambah');
    }

    public function update(User $user, VisionMission $visionMission): bool
    {
        return $user->can('visimisi.ubah');
    }

    public function delete(User $user, VisionMission $visionMission): bool
    {
        return $user->can('visimisi.hapus');
    }
}
