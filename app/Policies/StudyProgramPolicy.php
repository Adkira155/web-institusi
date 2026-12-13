<?php

namespace App\Policies;

use App\Models\StudyProgram;
use App\Models\User;

class StudyProgramPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('prodi.lihat');
    }

    public function view(User $user, StudyProgram $studyProgram): bool
    {
        return $user->can('prodi.lihat');
    }

    public function create(User $user): bool
    {
        return $user->can('prodi.tambah');
    }

    public function update(User $user, StudyProgram $studyProgram): bool
    {
        return $user->can('prodi.ubah');
    }

    public function delete(User $user, StudyProgram $studyProgram): bool
    {
        return $user->can('prodi.hapus');
    }
}
