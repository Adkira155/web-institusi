<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    /**
     * Tampilkan daftar program studi aktif.
     */
    public function index(Request $request): View
    {
        $level = trim((string) $request->query('jenjang', ''));

        $levels = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('level')
            ->pluck('level')
            ->unique()
            ->values();

        $programs = StudyProgram::query()
            ->where('is_active', true)
            ->when($level !== '', function (Builder $query) use ($level) {
                $query->where('level', $level);
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.study-programs.index', [
            'programs' => $programs,
            'levels' => $levels,
            'selectedLevel' => $level,
        ]);
    }

    /**
     * Tampilkan detail program studi aktif.
     */
    public function show(string $slug): View
    {
        $program = StudyProgram::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.study-programs.show', [
            'program' => $program,
        ]);
    }
}
