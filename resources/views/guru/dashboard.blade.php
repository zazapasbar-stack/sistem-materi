<x-dashboard-layout title="Dashboard Guru" subtitle="Kelola materi ajar, soal kuis, diskusi siswa, dan laporan mengajar">
    @foreach($pinnedPengumuman as $notice)
        <div class="notice-strip">
            <div>
                <span class="badge badge-gold" style="margin-bottom:4px;">Pengumuman</span>
                <div style="font-weight:700;font-size:15px;">{{ $notice->judul }}</div>
                <div style="font-size:13px;color:var(--text-secondary);">{{ Str::limit($notice->isi, 150) }}</div>
            </div>
            <a href="{{ route('pengumuman.index') }}" class="btn btn-outline btn-sm">Buka Papan</a>
        </div>
    @endforeach

    <div class="hero-banner">
        <div>
            <div class="hero-banner-badge">Portal Pengajar Eksekutif</div>
            <h2>Halo, {{ Auth::user()->name }}!</h2>
            <p>Unggah modul PDF, video, presentasi, tambahkan kuis latihan otomatis, serta jawab pertanyaan siswa langsung di ruang diskusi.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('guru.materi.create') }}" class="btn btn-gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Upload Materi Baru
            </a>
            <a href="{{ route('pengumuman.index') }}" class="btn btn-glass">
                Buat Pengumuman
            </a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Materi Saya</span>
                <div class="stat-icon indigo">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $totalMateriSaya }}</div>
            <div class="stat-meta">{{ $totalFileSaya }} lampiran file aktif</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Interaksi Siswa</span>
                <div class="stat-icon sky">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $totalViewsSaya }}</div>
            <div class="stat-meta">Total view &amp; unduhan materi Anda</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Diskusi Masuk</span>
                <div class="stat-icon emerald">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $totalDiskusiSaya }}</div>
            <div class="stat-meta">Pertanyaan &amp; komentar di materi Anda</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Mapel &amp; Kategori</span>
                <div class="stat-icon amber">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $totalMapel }} / {{ $totalKategori }}</div>
            <div class="stat-meta">Mata pelajaran &amp; kategori tersedia</div>
        </div>
    </div>

    <div class="grid-3-2">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Aktivitas Upload Anda (7 Hari Terakhir)</h3>
                    <p class="panel-subtitle">Grafik materi yang Anda unggah per hari</p>
                </div>
                <a href="{{ route('guru.laporan.index') }}" class="btn btn-outline btn-sm">Laporan Saya</a>
            </div>
            <div class="panel-body">
                @php
                    $maxDaily = max(collect($weeklyUploads)->max('count'), 1);
                @endphp
                <div class="bar-chart">
                    @foreach($weeklyUploads as $day)
                        @php
                            $pct = $day['count'] > 0 ? max(round(($day['count'] / $maxDaily) * 100), 14) : 6;
                        @endphp
                        <div class="bar-col">
                            <span class="bar-count">{{ $day['count'] }}</span>
                            <div class="bar-track">
                                <div class="bar-fill" style="height: {{ $pct }}%;"></div>
                            </div>
                            <span class="bar-label">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Materi Saya per Mapel</h3>
                    <p class="panel-subtitle">Sebaran kontribusi bahan ajar Anda</p>
                </div>
                <a href="{{ route('guru.referensi') }}" class="btn btn-outline btn-sm">Referensi</a>
            </div>
            <div class="panel-body">
                @php
                    $maxMapel = max($mapelSaya->max('materi_count') ?? 1, 1);
                @endphp
                @forelse($mapelSaya as $mapel)
                    <div class="progress-row">
                        <div class="progress-head">
                            <span>{{ $mapel->nama_mapel }}</span>
                            <span style="color:var(--text-muted);">{{ $mapel->materi_count }} materi</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: {{ round(($mapel->materi_count / $maxMapel) * 100) }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p style="color:var(--text-muted);font-size:13.5px;margin:0;">Belum ada mata pelajaran terdaftar.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Materi Terbaru yang Anda Unggah</h3>
                <p class="panel-subtitle">Kelola cepat materi, lampiran, dan kuis latihan</p>
            </div>
            <a href="{{ route('guru.materi.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Judul Materi</th>
                        <th>Mata Pelajaran</th>
                        <th>Kategori</th>
                        <th>Lampiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentMateri as $item)
                        <tr>
                            <td>
                                <div style="font-weight:600;">{{ $item->judul }}</div>
                                <div style="font-size:12px;color:var(--text-muted);">{{ $item->created_at?->diffForHumans() }}</div>
                            </td>
                            <td><span class="badge badge-sky">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</span></td>
                            <td><span class="badge badge-indigo">{{ $item->kategori->nama_kategori ?? '-' }}</span></td>
                            <td><span class="badge badge-slate">{{ $item->files->count() }} file</span></td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('guru.materi.show', $item) }}" class="btn btn-outline btn-sm">Lihat</a>
                                    <a href="{{ route('guru.materi.kuis.manage', $item) }}" class="btn btn-emerald btn-sm">Kuis</a>
                                    <a href="{{ route('guru.materi.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <h3>Belum Ada Materi</h3>
                                    <p>Mulai unggah materi pembelajaran pertama Anda untuk siswa.</p>
                                    <a href="{{ route('guru.materi.create') }}" class="btn btn-primary" style="margin-top:10px;">+ Upload Materi</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>
