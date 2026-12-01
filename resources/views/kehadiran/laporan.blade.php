@extends('layout.app')

@section('title', 'Laporan Kehadiran')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Laporan Kehadiran</h1>
            <p class="page-sub">Klik nama kegiatan untuk melihat detail acara, daftar peserta hadir, dan catatan.</p>
        </div>
    </div>

    <div class="panel">
        <div class="table-responsive">
            <table class="table table-ev align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Total pendaftar</th>
                        <th>Hadir</th>
                        <th>Alpa</th>
                        <th>Belum dicatat</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td class="fw-semibold">
                                <a href="{{ route('kehadiran.laporan.detail', $event) }}" class="text-decoration-none">
                                    {{ $event->judul }}
                                </a>
                            </td>
                            <td class="text-nowrap">{{ $event->tanggal->format('d M Y') }}</td>
                            <td>{{ $event->registrations_count }}</td>
                            <td><span class="badge bg-success">{{ $event->hadir_count }}</span></td>
                            <td><span class="badge bg-danger">{{ $event->alpa_count }}</span></td>
                            <td>
                                {{ $event->registrations_count - $event->hadir_count - $event->alpa_count }}
                            </td>
                            <td>
                                <a href="{{ route('kehadiran.laporan.detail', $event) }}" class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada kegiatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
