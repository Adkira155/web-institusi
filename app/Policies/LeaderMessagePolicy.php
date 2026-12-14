<?php

namespace App\Policies;

use App\Models\LeaderMessage;
use App\Models\User;

class LeaderMessagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('sambutan.lihat');
    }

    public function view(User $user, LeaderMessage $leaderMessage): bool
    {
        return $user->can('sambutan.lihat');
    }

    public function create(User $user): bool
    {
        return $user->can('sambutan.tambah');
    }

    public function update(User $user, LeaderMessage $leaderMessage): bool
    {
        return $user->can('sambutan.ubah');
    }

    public function delete(User $user, LeaderMessage $leaderMessage): bool
    {
        return $user->can('sambutan.hapus');
    }
}
