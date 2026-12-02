<?php

namespace App\Http\Controllers;

use App\Services\GameCatalogService;
use App\Services\ScheduleService;
use App\Services\SpecialGuestService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(GameCatalogService $catalog, SpecialGuestService $guests): View
    {
        return view('welcome', [
            'gameDetails' => $catalog->details(),
            'specialGuests' => $guests->guests(),
            'specialGuestEvent' => $guests->event(),
        ]);
    }

    /**
     * Dedicated "Special Guests" page: navbar, guests section and footer only.
     */
    public function guests(GameCatalogService $catalog, SpecialGuestService $guests): View
    {
        return view('guests', [
            'gameDetails' => $catalog->details(),
            'specialGuests' => $guests->guests(),
            'specialGuestEvent' => $guests->event(),
        ]);
    }

    /**
     * Dedicated "Jadwal" page: navbar, schedule content and footer only.
     */
    public function jadwal(GameCatalogService $catalog, ScheduleService $schedule): View
    {
        $days = $schedule->days();

        return view('jadwal', [
            'gameDetails' => $catalog->details(),
            'scheduleDays' => $days,
            'scheduleEvent' => $schedule->event(),
            'scheduleSummary' => $schedule->summary($days),
            'schedulePoster' => $schedule->posterUrl(),
        ]);
    }
}
