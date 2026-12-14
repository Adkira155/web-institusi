<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Contracts\View\View;

class AgendaController extends Controller
{
    /**
     * Tampilkan daftar agenda yang masih berlangsung atau akan datang.
     */
    public function index(): View
    {
        $agendas = Agenda::query()
            ->active()
            ->upcoming()
            ->orderBy('event_date')
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.agenda.index', [
            'agendas' => $agendas,
        ]);
    }

    /**
     * Tampilkan detail agenda aktif berdasarkan slug.
     */
    public function show(string $slug): View
    {
        $agenda = Agenda::query()
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        return view('public.agenda.show', [
            'agenda' => $agenda,
        ]);
    }
}
