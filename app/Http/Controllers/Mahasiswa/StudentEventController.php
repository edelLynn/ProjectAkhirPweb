<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentEventController extends Controller
{
    //baru
    public function index(Request $request): View
    {
        $user = $request->user();

        // Semua event mendatang + event yang sudah diikuti (history)
        $allEvents = Event::with('category')
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->get();

        // Daftar registrasi user beserta data kehadiran (diindeks berdasarkan event_id)
        $userRegistrations = $user->registrations()
            ->with('attendance')
            ->get()
            ->keyBy('event_id');
        $registeredEventIds = $userRegistrations->keys()->toArray();

        // Event yang akan datang (belum lewat tanggal)
        $upcomingEvents = $allEvents->filter(fn ($e) => $e->tanggal->gte(today()));

        // Event yang sudah diikuti (sudah lewat tanggal DAN user terdaftar)
        $attendedEvents = $allEvents->filter(fn ($e) => $e->tanggal->lt(today()) && in_array($e->id, $registeredEventIds));

        // Event yang belum pernah didaftarkan (mendatang)
        $availableEvents = $upcomingEvents->filter(fn ($e) => !in_array($e->id, $registeredEventIds));

        return view('mahasiswa.kegiatan.index', [
            'upcomingEvents' => $upcomingEvents,
            'attendedEvents' => $attendedEvents,
            'availableEvents' => $availableEvents,
            'registeredEventIds' => $registeredEventIds,
            'userRegistrations' => $userRegistrations,
        ]);
    }

    //baru
    public function store(Request $request, Event $event): RedirectResponse
    {
        $user = $request->user();

        if ($event->tanggal->isBefore(today())) {
            return back()->with('error', 'Kegiatan yang sudah lewat tidak dapat didaftarkan.');
        }

        if (Registration::where('user_id', $user->id)->where('event_id', $event->id)->exists()) {
            return back()->with('error', 'Kamu sudah terdaftar pada kegiatan ini.');
        }

        Registration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'tanggal_daftar' => now(),
        ]);

        return back()->with('success', 'Berhasil mendaftar kegiatan.');
    }

    //baru
    public function destroy(Request $request, Event $event): RedirectResponse
    {
        Registration::where('user_id', $request->user()->id)
            ->where('event_id', $event->id)
            ->delete();

        return back()->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
