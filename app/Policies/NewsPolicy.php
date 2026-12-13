<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('berita.lihat');
    }

    public function view(User $user, News $news): bool
    {
        return $user->can('berita.lihat') && $this->canAccess($user, $news);
    }

    public function create(User $user): bool
    {
        return $user->can('berita.tambah');
    }

    public function update(User $user, News $news): bool
    {
        return $user->can('berita.ubah') && $this->canAccess($user, $news);
    }

    public function delete(User $user, News $news): bool
    {
        return $user->can('berita.hapus') && $this->canAccess($user, $news);
    }

    public function publish(User $user): bool
    {
        return $user->can('berita.terbitkan');
    }

    private function canAccess(User $user, News $news): bool
    {
        return $user->can('berita.terbitkan') || $news->user_id === $user->getKey();
    }
}
