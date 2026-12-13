<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    /**
     * Tampilkan informasi kontak institusi.
     */
    public function index(): View
    {
        $siteSetting = SiteSetting::query()->first();

        return view('public.contact.index', [
            'siteSetting' => $siteSetting,
        ]);
    }
}
