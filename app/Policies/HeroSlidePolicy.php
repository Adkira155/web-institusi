<?php

namespace App\Policies;

use App\Models\HeroSlide;
use App\Models\User;

class HeroSlidePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('hero.lihat');
    }

    public function view(User $user, HeroSlide $heroSlide): bool
    {
        return $user->can('hero.lihat');
    }

    public function create(User $user): bool
    {
        return $user->can('hero.tambah');
    }

    public function update(User $user, HeroSlide $heroSlide): bool
    {
        return $user->can('hero.ubah');
    }

    public function delete(User $user, HeroSlide $heroSlide): bool
    {
        return $user->can('hero.hapus');
    }
}
