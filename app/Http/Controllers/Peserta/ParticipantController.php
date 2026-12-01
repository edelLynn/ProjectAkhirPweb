<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\ParticipantRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    // Daftar peserta + pencarian (?q=...) + pagination
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $participants = User::query()
            ->withCount('registrations')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('nim', 'like', "%{$q}%")
                      ->orWhere('prodi', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('role', 'asc') // admin dulu ('admin' < 'mahasiswa')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('peserta.index', compact('participants', 'q'));
    }

    public function create()
    {
        $prodis = ['Informatika', 'Sistem Informasi', 'Teknologi Informasi', 'Ilmu Komputer'];
        return view('peserta.create', compact('prodis'));
    }

    public function store(ParticipantRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $participant = User::create($validated);

        return redirect()->route('participants.index')
            ->with('success', "Akun {$participant->name} ({$participant->role}) berhasil ditambahkan.");
    }

    public function show(string $id)
    {
        $participant = User::findOrFail($id)->load('registrations.event');

        return view('peserta.show', compact('participant'));
    }

    public function edit(string $id)
    {
        $participant = User::findOrFail($id);
        abort_if($participant->isSuperadmin() && !auth()->user()?->isSuperadmin(), 403, 'Akun superadmin tidak dapat diubah oleh admin.');

        $prodis = ['Informatika', 'Sistem Informasi', 'Teknologi Informasi', 'Ilmu Komputer'];

        return view('peserta.edit', compact('participant', 'prodis'));
    }

    public function update(ParticipantRequest $request, string $id): RedirectResponse
    {
        $participant = User::findOrFail($id);
        abort_if($participant->isSuperadmin() && !auth()->user()?->isSuperadmin(), 403, 'Akun superadmin tidak dapat diubah oleh admin.');

        $participant->update($request->validated());

        return redirect()->route('participants.index')
            ->with('success', "Data {$participant->name} berhasil diperbarui.");
    }

    public function destroy(string $id): RedirectResponse
    {
        $participant = User::findOrFail($id);
        $actor = auth()->user();

        // Cegah penghapusan admin lain atau diri sendiri
        if (!$participant->canBeDeletedBy($actor)) {
            return redirect()->route('participants.index')
                ->with('error', 'Akun ini tidak dapat dihapus.');
        }

        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', "Akun {$participant->name} berhasil dihapus.");
    }
}
