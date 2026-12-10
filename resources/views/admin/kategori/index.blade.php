<x-dashboard-layout title="Manajemen Kategori Materi" subtitle="Kelompokkan materi pembelajaran berdasarkan kategori">
    <div class="stat-grid stat-grid-3">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Kategori</span>
                <div class="stat-icon indigo">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $kategori->count() }}</div>
            <div class="stat-meta">Kategori materi aktif</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Materi Terklasifikasi</span>
                <div class="stat-icon sky">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $kategori->sum('materi_count') }}</div>
            <div class="stat-meta">Total materi di semua kategori</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Akses Guru</span>
                <div class="stat-icon emerald">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
            </div>
            <div class="stat-value" style="font-size:22px;color:var(--emerald);">Tersedia</div>
            <div class="stat-meta">Dapat dipilih saat unggah materi</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Daftar Kategori Materi</h3>
                <p class="panel-subtitle">Contoh: Modul Praktikum, Slide Presentasi, Rangkuman, Video Tutorial</p>
            </div>
            <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
        </div>

        <div class="panel-body" style="padding-bottom:10px;">
            <form method="GET" action="{{ route('admin.kategori.index') }}" class="filter-bar">
                <input type="text" name="search" class="form-control" style="max-width:300px;" placeholder="Cari kategori..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if(request()->filled('search'))
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Materi</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="font-weight:600;">{{ $item->nama_kategori }}</td>
                            <td style="color:var(--text-secondary);">{{ $item->deskripsi ?: '-' }}</td>
                            <td><span class="badge badge-sky">{{ $item->materi_count }} materi</span></td>
                            <td>
                                <div style="display:flex;justify-content:center;gap:6px;">
                                    <a href="{{ route('admin.kategori.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                                    <h3>Belum Ada Kategori</h3>
                                    <p>Silakan tambahkan kategori materi baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>
