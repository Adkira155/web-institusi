<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda publik.
     */
    public function __invoke(): View
    {
        $heroSlides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('public.home', [
            'heroSlides' => $heroSlides,
        ]);
    }
}
