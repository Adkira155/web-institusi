<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    /**
     * Tampilkan galeri fasilitas kampus.
     */
    public function index(): View
    {
        $facilities = Facility::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.facilities.index', [
            'facilities' => $facilities,
        ]);
    }
}
