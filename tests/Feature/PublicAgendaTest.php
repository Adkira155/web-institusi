<?php

namespace Tests\Feature;

use App\Models\Agenda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAgendaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_halaman_daftar_dan_detail_agenda_dapat_dibuka(): void
    {
        $agenda = Agenda::query()
            ->where('is_active', true)
            ->orderBy('event_date')
            ->firstOrFail();

        $this->get(route('agendas.index'))
            ->assertOk()
            ->assertSee('Agenda Kegiatan')
            ->assertSee($agenda->title);

        $this->get(route('agendas.show', $agenda->slug))
            ->assertOk()
            ->assertSee($agenda->title)
            ->assertSee($agenda->location)
            ->assertSee('Kembali ke daftar agenda');
    }

    public function test_beranda_menampilkan_agenda_mendatang_dan_tautan_navbar(): void
    {
        $agenda = Agenda::query()
            ->where('is_active', true)
            ->orderBy('event_date')
            ->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Agenda Mendatang')
            ->assertSee($agenda->title)
            ->assertSee(route('agendas.index'), false);
    }

    public function test_agenda_nonaktif_tidak_tampil_dan_detailnya_404(): void
    {
        $agendaNonaktif = Agenda::query()->create([
            'title' => 'Agenda Internal Nonaktif',
            'slug' => 'agenda-internal-nonaktif',
            'description' => 'Agenda yang tidak ditampilkan ke publik.',
            'event_date' => now()->addDays(4)->toDateString(),
            'location' => 'Ruang Internal',
            'is_active' => false,
        ]);

        $this->get(route('agendas.index'))
            ->assertOk()
            ->assertDontSee($agendaNonaktif->title);

        $this->get(route('agendas.show', $agendaNonaktif->slug))
            ->assertNotFound();
    }

    public function test_agenda_lampau_tidak_tampil_di_daftar_tetapi_detail_tetap_dapat_dibuka(): void
    {
        $agendaLampau = Agenda::query()->create([
            'title' => 'Agenda Lampau yang Masih Aktif',
            'slug' => 'agenda-lampau-masih-aktif',
            'description' => 'Agenda yang telah selesai namun masih aktif.',
            'event_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(9)->toDateString(),
            'location' => 'Aula Lama',
            'is_active' => true,
        ]);

        $this->get(route('agendas.index'))
            ->assertOk()
            ->assertDontSee($agendaLampau->title);

        $this->get(route('agendas.show', $agendaLampau->slug))
            ->assertOk()
            ->assertSee($agendaLampau->title);
    }

    public function test_slug_agenda_yang_tidak_ada_memberi_404(): void
    {
        $this->get(route('agendas.show', 'agenda-tidak-ada'))
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan');
    }
}
