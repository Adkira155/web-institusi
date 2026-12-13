<?php

namespace App\Policies;

use App\Models\Testimonial;
use App\Models\User;

class TestimonialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('testimoni.lihat');
    }

    public function view(User $user, Testimonial $testimonial): bool
    {
        return $user->can('testimoni.lihat');
    }

    public function create(User $user): bool
    {
        return $user->can('testimoni.tambah');
    }

    public function update(User $user, Testimonial $testimonial): bool
    {
        return $user->can('testimoni.ubah');
    }

    public function delete(User $user, Testimonial $testimonial): bool
    {
        return $user->can('testimoni.hapus');
    }
}
