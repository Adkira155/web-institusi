<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_403_berbahasa_indonesia(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Akses Ditolak')
            ->assertSee('Anda tidak memiliki izin untuk membuka halaman ini.');
    }

    public function test_halaman_404_berbahasa_indonesia(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan');
    }
}
