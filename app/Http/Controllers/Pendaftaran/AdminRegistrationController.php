<?php

namespace App\Http\Controllers\Pendaftaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pendaftaran\AdminStoreRegistrationRequest;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminRegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $eventId = $request->integer('event_id');
        $q = trim((string) $request->query('q', ''));

        $registrations = Registration::with(['user', 'event', 'attendance'])
            ->when($eventId > 0, fn ($query) => $query->where('event_id', $eventId))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->whereHas('user', function ($uq) use ($q) {
                        $uq->where('name', 'like', "%{$q}%")
                           ->orWhere('nim', 'like', "%{$q}%")
                           ->orWhere('email', 'like', "%{$q}%");
                    })->orWhereHas('event', function ($eq) use ($q) {
                        $eq->where('judul', 'like', "%{$q}%");
                    });
                });
            })
            ->latest('tanggal_daftar')
            ->paginate(15)
            ->withQueryString();

        return view('pendaftaran.admin', [
            'registrations' => $registrations,
            'events' => Event::orderByDesc('tanggal')->orderBy('judul')->get(),
            'mahasiswa' => User::mahasiswa()->orderBy('name')->get(),
            'selectedEventId' => $eventId,
            'q' => $q,
        ]);
    }

    public function store(AdminStoreRegistrationRequest $request): RedirectResponse
    {
        $userId = $request->integer('user_id');
        $eventId = $request->integer('event_id');

        if (Registration::where('user_id', $userId)->where('event_id', $eventId)->exists()) {
            return back()
                ->withInput()
                ->with('error', 'Mahasiswa tersebut sudah terdaftar pada kegiatan ini.');
        }

        Registration::create([
            'user_id' => $userId,
            'event_id' => $eventId,
            'tanggal_daftar' => now(),
        ]);

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Pendaftaran mahasiswa berhasil ditambahkan.');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil dihapus.');
    }
}
