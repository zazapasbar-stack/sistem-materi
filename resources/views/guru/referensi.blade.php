<x-dashboard-layout title="Mata Pelajaran & Kategori" subtitle="Daftar referensi mata pelajaran dan kategori materi yang tersedia">
    <div class="grid-2">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Daftar Mata Pelajaran ({{ $mapelList->count() }})</h3>
                    <p class="panel-subtitle">Mata pelajaran aktif di kurikulum sistem</p>
                </div>
                <a href="{{ route('guru.materi.create') }}" class="btn btn-primary btn-sm">+ Upload Materi</a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Deskripsi</th>
                            <th>Materi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mapelList as $mapel)
                            <tr>
                                <td style="font-weight:600;">{{ $mapel->nama_mapel }}</td>
                                <td style="color:var(--text-secondary);">{{ $mapel->deskripsi ?: '-' }}</td>
                                <td><span class="badge badge-sky">{{ $mapel->materi_count }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada mata pelajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Daftar Kategori Materi ({{ $kategoriList->count() }})</h3>
                    <p class="panel-subtitle">Klasifikasi jenis materi pembelajaran</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Materi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoriList as $kat)
                            <tr>
                                <td style="font-weight:600;">{{ $kat->nama_kategori }}</td>
                                <td style="color:var(--text-secondary);">{{ $kat->deskripsi ?: '-' }}</td>
                                <td><span class="badge badge-indigo">{{ $kat->materi_count }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada kategori materi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-dashboard-layout>
