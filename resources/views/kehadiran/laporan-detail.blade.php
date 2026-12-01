@extends('layout.app')

@section('title', 'Detail Laporan — ' . $event->judul)

@section('content')
    <div class="page-head">
        <div>
            <a href="{{ route('kehadiran.laporan') }}" class="text-decoration-none small">&larr; Kembali ke Laporan</a>
            <h1 class="page-title mt-1">{{ $event->judul }}</h1>
            <p class="page-sub">Detail kegiatan, daftar kehadiran peserta, dan catatan.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-3">
            <div class="panel stat">
                <span class="stat-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                <div>
                    <div class="stat-label">Total Pendaftar</div>
                    <div class="stat-value">{{ $registrations->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel stat">
                <span class="stat-icon text-success"><i class="bi bi-check-circle" aria-hidden="true"></i></span>
                <div>
                    <div class="stat-label">Hadir</div>
                    <div class="stat-value">{{ $hadirCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel stat">
                <span class="stat-icon text-danger"><i class="bi bi-x-circle" aria-hidden="true"></i></span>
                <div>
                    <div class="stat-label">Alpa</div>
                    <div class="stat-value">{{ $alpaCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel stat">
                <span class="stat-icon text-warning"><i class="bi bi-clock" aria-hidden="true"></i></span>
                <div>
                    <div class="stat-label">Belum Dicatat</div>
                    <div class="stat-value">{{ $belumDicatatCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="panel mb-4">
        <h2 class="panel-head">Informasi Kegiatan</h2>
        <div class="panel-body">
            <dl class="detail-list">
                <dt>Nama Kegiatan</dt>
                <dd class="fw-semibold">{{ $event->judul }}</dd>

                <dt>Kategori</dt>
                <dd><span class="badge-soft">{{ $event->category?->nama ?? 'Umum' }}</span></dd>

                <dt>Tanggal</dt>
                <dd>{{ $event->tanggal->translatedFormat('d M Y') }}</dd>

                <dt>Waktu Mulai</dt>
                <dd>{{ $event->waktu_mulai ? substr($event->waktu_mulai, 0, 5) . ' WIB' : '-' }}</dd>

                <dt>Lokasi</dt>
                <dd>{{ $event->lokasi ?: '-' }}</dd>

                <dt>Deskripsi</dt>
                <dd>{{ $event->deskripsi ?: '-' }}</dd>
            </dl>
        </div>
    </div>

    <div class="panel">
        <h2 class="panel-head">Daftar Kehadiran &amp; Catatan Peserta</h2>
        <div class="table-responsive">
            <table class="table table-ev align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Prodi</th>
                        <th>Status</th>
                        <th>Waktu Dicatat</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $registration)
                        @php $attendance = $registration->attendance; @endphp
                        <tr>
                            <td class="fw-semibold">{{ $registration->user->name }}</td>
                            <td>{{ $registration->user->nim ?? '-' }}</td>
                            <td>{{ $registration->user->prodi ?? '-' }}</td>
                            <td>
                                @if ($attendance)
                                    <span class="badge {{ $attendance->status === 'hadir' ? 'bg-success' : 'bg-danger' }}">
                                        {{ ucfirst($attendance->status) }}
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum dicatat</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                {{ $attendance?->waktu_dicatat ? $attendance->waktu_dicatat->format('d M Y H:i') : '-' }}
                            </td>
                            <td>{{ $attendance?->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada peserta yang mendaftar pada kegiatan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
