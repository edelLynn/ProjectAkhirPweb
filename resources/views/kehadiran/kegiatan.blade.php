@extends('layout.app')

@section('title', 'Kehadiran Kegiatan')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Kehadiran Kegiatan</h1>
            <p class="page-sub">Pilih kegiatan untuk mencatat kehadiran peserta.</p>
        </div>
    </div>

    <div class="panel">
        <div class="table-responsive">
            <table class="table table-ev align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Pendaftar</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>{{ $event->judul }}</td>
                            <td>{{ $event->tanggal->format('d M Y') }}</td>
                            <td><span class="badge-soft">{{ $event->registrations_count }}</span></td>
                            <td>
                                <a href="{{ route('kehadiran.peserta', $event) }}"
                                   class="btn btn-sm btn-primary">Catat kehadiran</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada kegiatan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
