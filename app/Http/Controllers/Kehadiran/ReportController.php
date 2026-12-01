<?php

namespace App\Http\Controllers\Kehadiran;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function tampilkan()
    {
        $events = Event::withCount('registrations')->withCount([
            'registrations as hadir_count' => fn ($query) => $query->whereHas(
                'attendance',
                fn ($attendance) => $attendance->where('status', 'hadir')
            ),
            'registrations as alpa_count' => fn ($query) => $query->whereHas(
                'attendance',
                fn ($attendance) => $attendance->where('status', 'alpa')
            ),
        ])->orderByDesc('tanggal')->get();

        return view('kehadiran.laporan', compact('events'));
    }

    public function detail(Event $event)
    {
        $event->load('category');

        $registrations = $event->registrations()
            ->with(['user', 'attendance'])
            ->get()
            ->sortBy('user.name');

        $hadirCount = $registrations->filter(fn ($r) => $r->attendance?->status === 'hadir')->count();
        $alpaCount = $registrations->filter(fn ($r) => $r->attendance?->status === 'alpa')->count();
        $belumDicatatCount = $registrations->count() - $hadirCount - $alpaCount;

        return view('kehadiran.laporan-detail', compact(
            'event',
            'registrations',
            'hadirCount',
            'alpaCount',
            'belumDicatatCount',
        ));
    }
}
