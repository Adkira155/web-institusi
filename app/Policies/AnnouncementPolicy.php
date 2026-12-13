<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('pengumuman.lihat');
    }

    public function view(User $user, Announcement $announcement): bool
    {
        return $user->can('pengumuman.lihat') && $this->canAccess($user, $announcement);
    }

    public function create(User $user): bool
    {
        return $user->can('pengumuman.tambah');
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->can('pengumuman.ubah') && $this->canAccess($user, $announcement);
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->can('pengumuman.hapus') && $this->canAccess($user, $announcement);
    }

    public function publish(User $user): bool
    {
        return $user->can('pengumuman.terbitkan');
    }

    private function canAccess(User $user, Announcement $announcement): bool
    {
        return $user->can('pengumuman.terbitkan') || $announcement->user_id === $user->getKey();
    }
}
