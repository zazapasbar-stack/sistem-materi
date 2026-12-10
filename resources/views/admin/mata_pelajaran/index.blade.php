<x-dashboard-layout title="Manajemen Mata Pelajaran" subtitle="Kelola seluruh daftar mata pelajaran yang tersedia di sistem">
    <div class="stat-grid stat-grid-3">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Mata Pelajaran</span>
                <div class="stat-icon indigo">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $mataPelajaran->count() }}</div>
            <div class="stat-meta">Mata pelajaran terdaftar</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Materi Terkait</span>
                <div class="stat-icon sky">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $mataPelajaran->sum('materi_count') }}</div>
            <div class="stat-meta">Materi terhubung ke mata pelajaran</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Status Kurikulum</span>
                <div class="stat-icon emerald">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
            </div>
            <div class="stat-value" style="font-size:22px;color:var(--emerald);">Aktif</div>
            <div class="stat-meta">Siap digunakan oleh Guru &amp; Siswa</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Daftar Mata Pelajaran</h3>
                <p class="panel-subtitle">Kelola nama dan deskripsi setiap mata pelajaran</p>
            </div>
            <a href="{{ route('admin.mata-pelajaran.create') }}" class="btn btn-primary">+ Tambah Mata Pelajaran</a>
        </div>

        <div class="panel-body" style="padding-bottom:10px;">
            <form method="GET" action="{{ route('admin.mata-pelajaran.index') }}" class="filter-bar">
                <input type="text" name="search" class="form-control" style="max-width:300px;" placeholder="Cari mata pelajaran..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if(request()->filled('search'))
                    <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Materi</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mataPelajaran as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="font-weight:600;">{{ $item->nama_mapel }}</td>
                            <td style="color:var(--text-secondary);">{{ $item->deskripsi ?: '-' }}</td>
                            <td><span class="badge badge-indigo">{{ $item->materi_count }} materi</span></td>
                            <td>
                                <div style="display:flex;justify-content:center;gap:6px;">
                                    <a href="{{ route('admin.mata-pelajaran.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.mata-pelajaran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <h3>Belum Ada Mata Pelajaran</h3>
                                    <p>Silakan tambahkan mata pelajaran baru untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>
