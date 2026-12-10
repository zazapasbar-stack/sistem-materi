<x-dashboard-layout title="Dashboard Administrator" subtitle="Pusat kendali statistik sistem, materi populer, pengguna, dan pengumuman">
    @if(!$extendedReady)
        <div class="notice-strip">
            <div>
                <strong>Aktifkan Penyimpanan Fitur Baru</strong>
                <div style="font-size:13px;color:var(--text-secondary);">Jalankan <code>php artisan migrate</code> di terminal agar fitur Diskusi, Kuis, Pengumuman, Statistik View/Download, dan Progres Belajar tersimpan penuh di database.</div>
            </div>
        </div>
    @endif

    @foreach($pinnedPengumuman as $notice)
        <div class="notice-strip">
            <div>
                <span class="badge badge-gold" style="margin-bottom:4px;">Pengumuman {{ $notice->is_pinned ? 'Disematkan' : 'Terbaru' }}</span>
                <div style="font-weight:700;font-size:15px;">{{ $notice->judul }}</div>
                <div style="font-size:13px;color:var(--text-secondary);">{{ Str::limit($notice->isi, 150) }}</div>
            </div>
            <a href="{{ route('pengumuman.index') }}" class="btn btn-outline btn-sm">Buka Papan</a>
        </div>
    @endforeach

    <!-- Hero Banner -->
    <div class="hero-banner">
        <div>
            <div class="hero-banner-badge">Royal Executive Panel</div>
            <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p>Pantau aktivitas belajar siswa, performa materi populer, distribusi mata pelajaran, dan kelola seluruh ekosistem EduMateri Pro.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.materi.create') }}" class="btn btn-gold">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Upload Materi
            </a>
            <a href="{{ route('pengumuman.index') }}" class="btn btn-glass">
                Buat Pengumuman
            </a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-glass">
                + Tambah User
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pengguna</span>
                <div class="stat-icon indigo">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-meta">{{ $roleCounts['guru'] }} Guru &middot; {{ $roleCounts['siswa'] }} Siswa &middot; {{ $roleCounts['admin'] }} Admin</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Materi &amp; Lampiran</span>
                <div class="stat-icon emerald">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $totalMateri }}</div>
            <div class="stat-meta">{{ $totalFiles }} file terunggah &middot; {{ $totalKategori }} kategori</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Mata Pelajaran</span>
                <div class="stat-icon sky">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $totalMapel }}</div>
            <div class="stat-meta">Kurikulum mata pelajaran aktif</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Interaksi &amp; Diskusi</span>
                <div class="stat-icon amber">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $totalInteraksi }}</div>
            <div class="stat-meta">{{ $totalDiskusi }} komentar diskusi tercatat</div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid-3-2">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Aktivitas Upload Materi (7 Hari Terakhir)</h3>
                    <p class="panel-subtitle">Jumlah materi pembelajaran baru yang dipublikasikan setiap hari</p>
                </div>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline btn-sm">Laporan Lengkap</a>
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
                        <div class="bar-col" title="{{ $day['date'] }}: {{ $day['count'] }} materi">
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
                    <h3 class="panel-title">Distribusi per Mata Pelajaran</h3>
                    <p class="panel-subtitle">Mata pelajaran dengan materi terbanyak</p>
                </div>
                <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-outline btn-sm">Kelola</a>
            </div>
            <div class="panel-body">
                @php
                    $maxMapel = max($mapelDistribution->max('materi_count') ?? 1, 1);
                @endphp
                @forelse($mapelDistribution as $mapel)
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
                    <p style="color:var(--text-muted);font-size:13.5px;margin:0;">Belum ada data mata pelajaran.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Popular + Recent Tables -->
    <div class="grid-2">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Materi Terbaru</h3>
                    <p class="panel-subtitle">5 materi terakhir yang ditambahkan</p>
                </div>
                <a href="{{ route('admin.materi.index') }}" class="btn btn-outline btn-sm">Semua Materi</a>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Judul Materi</th>
                            <th>Mapel</th>
                            <th>File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMateri as $item)
                            <tr>
                                <td>
                                    <div style="font-weight:600;">{{ $item->judul }}</div>
                                    <div style="font-size:12px;color:var(--text-muted);">Oleh {{ $item->user->name ?? '-' }}</div>
                                </td>
                                <td><span class="badge badge-sky">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</span></td>
                                <td><span class="badge badge-slate">{{ $item->files->count() }} file</span></td>
                                <td>
                                    <a href="{{ route('admin.materi.show', $item) }}" class="btn btn-outline btn-sm">Buka</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;color:var(--text-muted);padding:26px;">Belum ada materi diunggah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">{{ $popularMateri->count() ? 'Materi Terpopuler' : 'Pengguna Terbaru' }}</h3>
                    <p class="panel-subtitle">{{ $popularMateri->count() ? 'Berdasarkan jumlah view & unduhan siswa' : 'Akun yang baru terdaftar di sistem' }}</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">Kelola User</a>
            </div>
            <div class="table-wrap">
                @if($popularMateri->count())
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Judul Materi</th>
                                <th>Pengunggah</th>
                                <th>Interaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($popularMateri as $pop)
                                <tr>
                                    <td><a href="{{ route('admin.materi.show', $pop) }}" style="font-weight:600;color:var(--accent);">{{ $pop->judul }}</a></td>
                                    <td style="color:var(--text-secondary);">{{ $pop->user->name ?? '-' }}</td>
                                    <td><span class="badge badge-gold">{{ $pop->logs_count }} aktivitas</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $usr)
                                @php
                                    $roleClass = match($usr->role) {
                                        'admin' => 'badge-rose',
                                        'guru' => 'badge-indigo',
                                        default => 'badge-emerald',
                                    };
                                @endphp
                                <tr>
                                    <td style="font-weight:600;">{{ $usr->name }}</td>
                                    <td style="color:var(--text-secondary);">{{ $usr->email }}</td>
                                    <td><span class="badge {{ $roleClass }}">{{ ucfirst($usr->role) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align:center;color:var(--text-muted);padding:26px;">Belum ada pengguna.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-dashboard-layout>
