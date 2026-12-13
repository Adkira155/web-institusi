<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\LeaderMessage;
use App\Models\SiteSetting;
use App\Models\VisionMission;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan profil institusi.
     */
    public function index(): View
    {
        $siteSetting = SiteSetting::query()->first();

        $leaderMessages = LeaderMessage::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $visions = VisionMission::query()
            ->where('type', 'visi')
            ->orderBy('sort_order')
            ->get();

        $missions = VisionMission::query()
            ->where('type', 'misi')
            ->orderBy('sort_order')
            ->get();

        $objectives = VisionMission::query()
            ->where('type', 'tujuan')
            ->orderBy('sort_order')
            ->get();

        return view('public.profile.index', [
            'siteSetting' => $siteSetting,
            'leaderMessages' => $leaderMessages,
            'visions' => $visions,
            'missions' => $missions,
            'objectives' => $objectives,
        ]);
    }
}
