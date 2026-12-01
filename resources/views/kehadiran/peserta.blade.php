@extends('layout.app')

@section('title', $event->judul . ' — Kehadiran')

@section('content')
    <div class="page-head">
        <div>
            <a href="{{ route('kehadiran.kegiatan') }}" class="text-decoration-none small">&larr; Kembali</a>
            <h1 class="page-title mt-1">{{ $event->judul }}</h1>
            <p class="page-sub">{{ $event->tanggal->format('d M Y') }} &middot; {{ $event->lokasi }}</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel">
        <form method="POST" action="{{ route('kehadiran.simpan') }}">
            @csrf
            <div class="table-responsive">
                <table class="table table-ev align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrations as $registration)
                            <tr>
                                <td>{{ $registration->user->name }}</td>
                                <td>{{ $registration->user->nim }}</td>
                                <td>
                                    <select name="status[{{ $registration->id }}]" class="form-select form-select-sm @error("status.{$registration->id}") is-invalid @enderror" style="width: auto;">
                                        @foreach (['hadir', 'alpa'] as $status)
                                            <option value="{{ $status }}"
                                                @selected(old("status.{$registration->id}", $registration->attendance?->status) === $status)>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="catatan[{{ $registration->id }}]"
                                           value="{{ old("catatan.{$registration->id}", $registration->attendance?->catatan) }}"
                                           class="form-control form-control-sm @error("catatan.{$registration->id}") is-invalid @enderror">
                                </td>
                                <td>
                                    <button type="submit"
                                            name="save_row"
                                            value="{{ $registration->id }}"
                                            class="btn btn-primary btn-sm">Simpan</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada peserta terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>
@endsection
