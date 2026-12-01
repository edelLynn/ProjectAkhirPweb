@extends('layout.app')

@section('title', 'Kelola Pendaftaran')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Kelola Pendaftaran</h1>
            <p class="page-sub">Daftarkan mahasiswa ke kegiatan atau hapus pendaftaran peserta.</p>
        </div>
    </div>

    <div class="panel mb-3">
        <div class="panel-head">Tambah Pendaftaran Mahasiswa</div>
        <div class="panel-body">
            <form method="POST" action="{{ route('admin.pendaftaran.store') }}" class="row g-3 align-items-end" novalidate>
                @csrf
                <div class="col-md-5">
                    <label for="user_id" class="form-label">Mahasiswa</label>
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option value="">-- Pilih mahasiswa --</option>
                        @foreach ($mahasiswa as $mhs)
                            <option value="{{ $mhs->id }}" @selected(old('user_id') == $mhs->id)>
                                {{ $mhs->name }}{{ $mhs->nim ? ' (' . $mhs->nim . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label for="event_id" class="form-label">Kegiatan</label>
                    <select name="event_id" id="event_id" class="form-select @error('event_id') is-invalid @enderror" required>
                        <option value="">-- Pilih kegiatan --</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}" @selected(old('event_id') == $event->id)>
                                {{ $event->judul }} ({{ $event->tanggal->translatedFormat('d M Y') }})
                            </option>
                        @endforeach
                    </select>
                    @error('event_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Daftarkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="panel">
        <div class="panel-body border-bottom">
            <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select name="event_id" class="form-select" aria-label="Filter kegiatan">
                        <option value="">Semua kegiatan</option>
                        @foreach ($events as $event)
                            <option value="{{ $event->id }}" @selected($selectedEventId === $event->id)>
                                {{ $event->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="search" name="q" value="{{ $q }}" class="form-control"
                           placeholder="Cari nama, NIM, email, atau kegiatan">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    @if ($selectedEventId > 0 || $q !== '')
                        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-link">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-ev align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>NIM</th>
                        <th>Kegiatan</th>
                        <th>Tanggal Daftar</th>
                        <th>Kehadiran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $reg)
                        <tr>
                            <td>{{ $registrations->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold">{{ $reg->user->name }}</div>
                                <div class="small text-muted">{{ $reg->user->email }}</div>
                            </td>
                            <td>{{ $reg->user->nim ?? '-' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $reg->event->judul }}</div>
                                <div class="small text-muted">{{ $reg->event->tanggal->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="text-nowrap">{{ $reg->tanggal_daftar?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                            <td>
                                @if ($reg->attendance)
                                    <span class="badge {{ $reg->attendance->status === 'hadir' ? 'bg-success' : 'bg-danger' }}">
                                        {{ ucfirst($reg->attendance->status) }}
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum dicatat</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.pendaftaran.destroy', $reg) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus pendaftaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($registrations->total() > 0)
            <div class="panel-foot pager d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="small text-muted">
                    Menampilkan {{ $registrations->firstItem() }}–{{ $registrations->lastItem() }}
                    dari {{ $registrations->total() }} pendaftaran
                </span>
                {{ $registrations->links() }}
            </div>
        @endif
    </div>
@endsection
