@extends('layout.app')

@section('title', 'Kegiatan Mahasiswa')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Kegiatan Mahasiswa</h1>
            <p class="page-sub">Temukan kegiatan dan daftar secara mandiri.</p>
        </div>
    </div>

    {{-- Event Cards: Available Events (Belum diikuti, bisa didaftar) --}}
    @if ($availableEvents->isNotEmpty())
        <div class="mb-4">
            <h2 class="h5 mb-3"><i class="bi bi-calendar-plus text-primary me-2"></i>Kegiatan Mendatang (Tersedia)</h2>
            <div class="row g-3">
                @foreach ($availableEvents as $event)
                    <div class="col-md-6 col-xl-4">
                        <article class="panel h-100">
                            <div class="panel-body">
                                <span class="badge bg-light text-dark mb-2">{{ $event->category?->nama ?? 'Umum' }}</span>
                                <h2 class="h5">{{ $event->judul }}</h2>
                                <p class="text-muted small mb-2">{{ $event->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                                <dl class="small mb-3">
                                    <dt>Tanggal</dt>
                                    <dd>{{ $event->tanggal->translatedFormat('d M Y') }}</dd>
                                    @if ($event->waktu_mulai)
                                        <dt>Waktu Mulai</dt>
                                        <dd>{{ \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') }}</dd>
                                    @endif
                                    <dt>Lokasi</dt>
                                    <dd>{{ $event->lokasi ?: '-' }}</dd>
                                </dl>
                                <form method="POST" action="{{ route('mahasiswa.kegiatan.store', $event) }}">
                                    @csrf
                                    <button class="btn btn-primary w-100">Daftar Kegiatan</button>
                                </form>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Event Cards: Upcoming Events (Sudah daftar, belum lewat) --}}
    @if ($upcomingEvents->filter(fn ($e) => in_array($e->id, $registeredEventIds))->isNotEmpty())
        <div class="mb-4">
            <h2 class="h5 mb-3"><i class="bi bi-calendar-check text-success me-2"></i>Kegiatan yang Akan Diikuti</h2>
            <div class="row g-3">
                @foreach ($upcomingEvents as $event)
                    @if (in_array($event->id, $registeredEventIds))
                        <div class="col-md-6 col-xl-4">
                            <article class="panel h-100 border-success">
                                <div class="panel-body">
                                    <span class="badge bg-success mb-2">Sudah Terdaftar</span>
                                    <span class="badge bg-light text-dark mb-2">{{ $event->category?->nama ?? 'Umum' }}</span>
                                    <h2 class="h5">{{ $event->judul }}</h2>
                                    <p class="text-muted small mb-2">{{ $event->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                                    <dl class="small mb-3">
                                        <dt>Tanggal</dt>
                                        <dd>{{ $event->tanggal->translatedFormat('d M Y') }}</dd>
                                        @if ($event->waktu_mulai)
                                            <dt>Waktu Mulai</dt>
                                            <dd>{{ \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') }}</dd>
                                        @endif
                                        <dt>Lokasi</dt>
                                        <dd>{{ $event->lokasi ?: '-' }}</dd>
                                    </dl>
                                    <form method="POST" action="{{ route('mahasiswa.kegiatan.destroy', $event) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger w-100">Batalkan Pendaftaran</button>
                                    </form>
                                </div>
                            </article>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    {{-- Event Cards: Attended Events (History - sudah lewat dan sudah daftar) --}}
    @if ($attendedEvents->isNotEmpty())
        <div class="mb-4">
            <h2 class="h5 mb-3"><i class="bi bi-clock-history text-info me-2"></i>Riwayat Kegiatan yang Diikuti</h2>
            <div class="row g-3">
                @foreach ($attendedEvents as $event)
                    <div class="col-md-6 col-xl-4">
                        <article class="panel h-100 border-info">
                            <div class="panel-body">
                                <span class="badge bg-info text-dark mb-2">Selesai</span>
                                <span class="badge bg-light text-dark mb-2">{{ $event->category?->nama ?? 'Umum' }}</span>
                                <h2 class="h5">{{ $event->judul }}</h2>
                                <p class="text-muted small mb-2">{{ $event->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                                <dl class="small mb-3">
                                    <dt>Tanggal</dt>
                                    <dd>{{ $event->tanggal->translatedFormat('d M Y') }}</dd>
                                    @if ($event->waktu_mulai)
                                        <dt>Waktu Mulai</dt>
                                        <dd>{{ \Carbon\Carbon::parse($event->waktu_mulai)->format('H:i') }}</dd>
                                    @endif
                                    <dt>Lokasi</dt>
                                    <dd>{{ $event->lokasi ?: '-' }}</dd>
                                </dl>
                                {{-- Tampilkan status kehadiran jika sudah dicatat --}}
                                @php
                                    $registration = $userRegistrations->get($event->id);
                                    $attendance = $registration?->attendance;
                                @endphp
                                @if ($attendance)
                                    <div class="alert alert-light mb-0 small">
                                        <strong>Kehadiran:</strong> {{ ucfirst($attendance->status) }}<br>
                                        @if ($attendance->catatan)
                                            <strong>Catatan:</strong> {{ $attendance->catatan }}<br>
                                        @endif
                                        <strong>Waktu dicatat:</strong> {{ $attendance->waktu_dicatat?->format('d M Y H:i') }}
                                    </div>
                                @else
                                    <div class="text-muted small">Belum ada data kehadiran</div>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Empty states --}}
    @if ($availableEvents->isEmpty() && $upcomingEvents->filter(fn ($e) => in_array($e->id, $registeredEventIds))->isEmpty() && $attendedEvents->isEmpty())
        <div class="panel panel-body text-center text-muted">
            Belum ada kegiatan.
        </div>
    @endif
@endsection
