<?php

namespace App\Policies;

use App\Models\Agenda;
use App\Models\User;

class AgendaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('agenda.lihat');
    }

    public function view(User $user, Agenda $agenda): bool
    {
        return $user->can('agenda.lihat');
    }

    public function create(User $user): bool
    {
        return $user->can('agenda.tambah');
    }

    public function update(User $user, Agenda $agenda): bool
    {
        return $user->can('agenda.ubah');
    }

    public function delete(User $user, Agenda $agenda): bool
    {
        return $user->can('agenda.hapus');
    }
}
