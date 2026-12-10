<x-dashboard-layout title="Beranda Belajar Siswa" subtitle="Jelajahi materi, kerjakan kuis latihan, dan pantau progres belajar Anda">
    @foreach($pinnedPengumuman as $notice)
        <div class="notice-strip">
            <div>
                <span class="badge badge-gold" style="margin-bottom:4px;">Pengumuman Penting</span>
                <div style="font-weight:700;font-size:15px;">{{ $notice->judul }}</div>
                <div style="font-size:13px;color:var(--text-secondary);">{{ Str::limit($notice->isi, 150) }}</div>
            </div>
            <a href="{{ route('pengumuman.index') }}" class="btn btn-outline btn-sm">Lihat Detail</a>
        </div>
    @endforeach

    <div class="hero-banner">
        <div>
            <div class="hero-banner-badge">Ruang Belajar Eksklusif</div>
            <h2>Semangat Belajar, {{ Auth::user()->name }}!</h2>
            <p>Pelajari materi interaktif dari guru, tulis catatan pribadi, ikuti diskusi tanya jawab, dan uji pemahamanmu lewat kuis latihan.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('siswa.materi.index') }}" class="btn btn-gold">
                Jelajahi Katalog Materi
            </a>
            <a href="{{ route('siswa.progres.index') }}" class="btn btn-glass">
                Progres &amp; Nilai Kuis
            </a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Materi Tersedia</span>
                <div class="stat-icon indigo">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $totalMateri }}</div>
            <div class="stat-meta">{{ $totalFiles }} file dalam {{ $totalMapel }} mapel</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Sudah Dipelajari</span>
                <div class="stat-icon emerald">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $doneCount }}</div>
            <div class="stat-meta">{{ $totalMateri > 0 ? round(($doneCount / $totalMateri) * 100) : 0 }}% dari seluruh materi</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Materi Tersimpan</span>
                <div class="stat-icon amber">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $bookmarkCount }}</div>
            <div class="stat-meta">Tersimpan di daftar Bookmark</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Rata-rata Nilai Kuis</span>
                <div class="stat-icon sky">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $avgQuizScore !== null ? round($avgQuizScore, 1) : '-' }}</div>
            <div class="stat-meta">Skor rata-rata latihan soal Anda</div>
        </div>
    </div>

    <!-- Filter cepat berdasarkan Mata Pelajaran -->
    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Pilih Mata Pelajaran</h3>
                <p class="panel-subtitle">Klik mata pelajaran untuk menyaring materi</p>
            </div>
            <a href="{{ route('siswa.mapel.index') }}" class="btn btn-outline btn-sm">Semua Mapel</a>
        </div>
        <div class="panel-body">
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                @forelse($mapelList as $mapel)
                    <a href="{{ route('siswa.materi.index', ['mapel_id' => $mapel->id]) }}" class="btn btn-outline">
                        <span>{{ $mapel->nama_mapel }}</span>
                        <span class="badge badge-indigo">{{ $mapel->materi_count }}</span>
                    </a>
                @empty
                    <span style="color:var(--text-muted);font-size:13.5px;">Belum ada mata pelajaran tersedia.</span>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Materi Terbaru -->
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
        <div>
            <h2 style="margin:0;font-size:18px;font-weight:700;">Materi Pembelajaran Terbaru</h2>
            <p style="margin:2px 0 0;font-size:13px;color:var(--text-muted);">Buka materi untuk membaca modul, menonton video, berdiskusi, atau mengerjakan kuis.</p>
        </div>
        <a href="{{ route('siswa.materi.index') }}" class="btn btn-primary btn-sm">Lihat Semua Materi</a>
    </div>

    @if($latestMateri->count())
        <div class="material-grid">
            @foreach($latestMateri as $item)
                @php $prog = $progressMap[$item->id] ?? null; @endphp
                <div class="material-card">
                    <div class="material-card-accent"></div>
                    <div class="material-card-body">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;flex-wrap:wrap;">
                            <span class="badge badge-sky">{{ $item->mataPelajaran->nama_mapel ?? 'Umum' }}</span>
                            @if($prog?->is_completed)
                                <span class="badge badge-emerald">Selesai ✓</span>
                            @else
                                <span class="badge badge-indigo">{{ $item->kategori->nama_kategori ?? 'Materi' }}</span>
                            @endif
                        </div>

                        <h3 class="material-card-title">
                            <a href="{{ route('siswa.materi.show', $item) }}">{{ $item->judul }}</a>
                        </h3>

                        <p class="material-card-desc">{{ $item->deskripsi ?: 'Materi pembelajaran siap dipelajari bersama lampiran pendukung.' }}</p>

                        <div style="display:flex;align-items:center;justify-content:space-between;font-size:12px;color:var(--text-muted);">
                            <span>Guru: {{ $item->user->name ?? '-' }}</span>
                            <span>{{ $item->files->count() }} lampiran</span>
                        </div>
                    </div>

                    <div class="material-card-footer">
                        @if($progressReady)
                            <div style="display:flex;gap:6px;">
                                <form action="{{ route('siswa.materi.bookmark', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $prog?->is_bookmarked ? 'btn-gold' : 'btn-outline' }}">
                                        {{ $prog?->is_bookmarked ? 'Tersimpan' : 'Simpan' }}
                                    </button>
                                </form>
                                <form action="{{ route('siswa.materi.complete', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $prog?->is_completed ? 'btn-emerald' : 'btn-outline' }}">
                                        {{ $prog?->is_completed ? 'Selesai' : 'Tandai Selesai' }}
                                    </button>
                                </form>
                            </div>
                        @endif
                        <a href="{{ route('siswa.materi.show', $item) }}" class="btn btn-primary btn-sm">Pelajari</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="panel">
            <div class="empty-state">
                <h3>Belum Ada Materi Tersedia</h3>
                <p>Guru belum mengunggah materi pembelajaran saat ini. Silakan cek kembali nanti.</p>
            </div>
        </div>
    @endif
</x-dashboard-layout>
