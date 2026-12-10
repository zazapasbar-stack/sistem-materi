@php
    $routePrefix = $isAdmin ? 'admin' : 'guru';
@endphp

<x-dashboard-layout title="Laporan & Statistik Materi" subtitle="Rekapitulasi distribusi materi pembelajaran, lampiran, dan ekspor data">
    <!-- Action & Filter -->
    <div class="panel no-print">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Filter &amp; Ekspor Laporan</h3>
                <p class="panel-subtitle">Cetak laporan PDF/Print atau unduh data dalam format CSV untuk Excel</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" onclick="window.print()" class="btn btn-outline">Cetak / Simpan PDF</button>
                <a href="{{ route($routePrefix . '.laporan.export', request()->query()) }}" class="btn btn-primary">Ekspor CSV</a>
            </div>
        </div>
        <div class="panel-body">
            <form method="GET" action="{{ route($routePrefix . '.laporan.index') }}" class="filter-bar" style="margin-bottom:0;">
                <select name="mapel_id" class="form-select" style="max-width:220px;">
                    <option value="">Semua Mata Pelajaran</option>
                    @foreach($perMapel as $mapel)
                        <option value="{{ $mapel->id }}" {{ (string) request('mapel_id') === (string) $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>

                <select name="kategori_id" class="form-select" style="max-width:200px;">
                    <option value="">Semua Kategori</option>
                    @foreach($perKategori as $kat)
                        <option value="{{ $kat->id }}" {{ (string) request('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary">Terapkan</button>
                @if(request()->filled('mapel_id') || request()->filled('kategori_id'))
                    <a href="{{ route($routePrefix . '.laporan.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Materi</span>
                <div class="stat-icon indigo">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $summary['total_materi'] }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Lampiran</span>
                <div class="stat-icon sky">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $summary['total_files'] }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Mata Pelajaran</span>
                <div class="stat-icon emerald">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $summary['total_mapel'] }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">{{ $isAdmin ? 'Guru / Siswa' : 'Kategori Aktif' }}</span>
                <div class="stat-icon amber">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
            </div>
            @if($isAdmin)
                <div class="stat-value" style="font-size:22px;">{{ $summary['total_guru'] }} / {{ $summary['total_siswa'] }}</div>
            @else
                <div class="stat-value">{{ $summary['total_kategori'] }}</div>
            @endif
        </div>
    </div>

    <div class="grid-2">
        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">Rekap per Mata Pelajaran</h3>
            </div>
            <div class="panel-body">
                @php $maxM = max($perMapel->max('materi_count') ?? 1, 1); @endphp
                @forelse($perMapel as $mapel)
                    <div class="progress-row">
                        <div class="progress-head">
                            <span>{{ $mapel->nama_mapel }}</span>
                            <span>{{ $mapel->materi_count }} materi</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: {{ round(($mapel->materi_count / $maxM) * 100) }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p style="color:var(--text-muted);margin:0;">Belum ada data.</p>
                @endforelse
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">{{ $isAdmin ? 'Kontributor Guru Teraktif' : 'Rekap Tipe File Lampiran' }}</h3>
            </div>
            <div class="panel-body">
                @if($isAdmin)
                    @forelse($topGuru as $guru)
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid var(--border);">
                            <span style="font-weight:600;">{{ $guru->name }}</span>
                            <span class="badge badge-indigo">{{ $guru->materi_count }} materi</span>
                        </div>
                    @empty
                        <p style="color:var(--text-muted);margin:0;">Belum ada akun guru.</p>
                    @endforelse
                @else
                    @forelse($fileBreakdown as $cat => $total)
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid var(--border);">
                            <span style="font-weight:600;text-transform:capitalize;">{{ $cat }}</span>
                            <span class="badge badge-sky">{{ $total }} file</span>
                        </div>
                    @empty
                        <p style="color:var(--text-muted);margin:0;">Belum ada file terunggah.</p>
                    @endforelse
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Rincian -->
    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Rincian Data Materi</h3>
                <p class="panel-subtitle">Menampilkan {{ $materiList->count() }} materi sesuai filter</p>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Materi</th>
                        <th>Mata Pelajaran</th>
                        <th>Kategori</th>
                        <th>Pengunggah</th>
                        <th>Lampiran</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materiList as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="font-weight:600;">{{ $item->judul }}</td>
                            <td><span class="badge badge-sky">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</span></td>
                            <td><span class="badge badge-indigo">{{ $item->kategori->nama_kategori ?? '-' }}</span></td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->files->count() }} file</td>
                            <td style="color:var(--text-muted);font-size:12.5px;">{{ $item->created_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;color:var(--text-muted);padding:28px;">Belum ada data materi untuk laporan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>
