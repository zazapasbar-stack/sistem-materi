<x-dashboard-layout title="Progres Belajar & Nilai Kuis" subtitle="Pantau pencapaian belajar Anda di setiap mata pelajaran">
    @if(!$ready)
        <div class="alert alert-error">
            <span>Tabel progres belajar belum dimigrasi. Jalankan <code>php artisan migrate</code> untuk menyimpan progres di database.</span>
        </div>
    @endif

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Progres Keseluruhan</span>
                <div class="stat-icon indigo">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $overallPercent }}%</div>
            <div class="stat-meta">{{ $completedCount }} dari {{ $totalMateri }} materi selesai</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Materi Tersimpan</span>
                <div class="stat-icon amber">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $bookmarkedCount }}</div>
            <div class="stat-meta">Bookmark bacaan ulang</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Rata-rata Skor Kuis</span>
                <div class="stat-icon emerald">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $avgScore !== null ? $avgScore : '-' }}</div>
            <div class="stat-meta">{{ $quizResults->count() }} riwayat pengerjaan kuis</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Catatan Belajar</span>
                <div class="stat-icon sky">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
            </div>
            <div class="stat-value">{{ $notesList->count() }}</div>
            <div class="stat-meta">Materi dengan catatan pribadi</div>
        </div>
    </div>

    <div class="grid-2">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Progres per Mata Pelajaran</h3>
                    <p class="panel-subtitle">Persentase penyelesaian modul pada setiap mata pelajaran</p>
                </div>
            </div>
            <div class="panel-body">
                @forelse($mapelProgress as $mp)
                    <div class="progress-row">
                        <div class="progress-head">
                            <a href="{{ route('siswa.materi.index', ['mapel_id' => $mp['id']]) }}" style="color:var(--accent);">{{ $mp['nama_mapel'] }}</a>
                            <span>{{ $mp['done'] }}/{{ $mp['total'] }} ({{ $mp['percent'] }}%)</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: {{ $mp['percent'] }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p style="color:var(--text-muted);margin:0;">Belum ada mata pelajaran.</p>
                @endforelse
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Riwayat Nilai Kuis Terbaru</h3>
                    <p class="panel-subtitle">Hasil latihan soal mandiri yang telah Anda selesaikan</p>
                </div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Materi</th>
                            <th>Benar</th>
                            <th>Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quizResults as $qr)
                            <tr>
                                <td>
                                    @if($qr->materi)
                                        <a href="{{ route('siswa.materi.show', $qr->materi) }}" style="font-weight:600;color:var(--accent);">{{ $qr->materi->judul }}</a>
                                    @else
                                        -
                                    @endif
                                    <div style="font-size:11.5px;color:var(--text-muted);">{{ $qr->created_at?->format('d M Y, H:i') }}</div>
                                </td>
                                <td>{{ $qr->jumlah_benar }}/{{ $qr->total_soal }}</td>
                                <td><span class="badge {{ $qr->skor >= 75 ? 'badge-emerald' : 'badge-amber' }}">{{ $qr->skor }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada kuis yang dikerjakan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Catatan Belajar Pribadi -->
    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Catatan Belajar Pribadi Saya</h3>
                <p class="panel-subtitle">Ringkasan catatan yang Anda tulis pada halaman materi</p>
            </div>
        </div>
        <div class="panel-body">
            @forelse($notesList as $note)
                @if($note->materi)
                    <div class="comment-card">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap;">
                            <a href="{{ route('siswa.materi.show', $note->materi) }}" style="font-weight:700;color:var(--accent);">{{ $note->materi->judul }}</a>
                            <span class="badge badge-sky">{{ $note->materi->mataPelajaran->nama_mapel ?? '-' }}</span>
                        </div>
                        <p style="margin:0;font-size:13.5px;white-space:pre-line;color:var(--text-secondary);">{{ $note->catatan_pribadi }}</p>
                    </div>
                @endif
            @empty
                <div class="empty-state" style="padding:26px;">
                    <h3>Belum Ada Catatan Pribadi</h3>
                    <p>Buka materi apa saja dan tuliskan rangkuman belajarmu di kolom Catatan Belajar Pribadi.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-dashboard-layout>
