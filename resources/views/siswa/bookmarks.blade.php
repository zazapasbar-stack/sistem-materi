<x-dashboard-layout title="Materi Tersimpan (Bookmark)" subtitle="Kumpulan materi favorit yang Anda simpan untuk dibaca ulang">
    @if(!$ready)
        <div class="alert alert-error">
            <span>Tabel bookmark belum dimigrasi. Jalankan <code>php artisan migrate</code> terlebih dahulu.</span>
        </div>
    @endif

    @if($bookmarks->count())
        <div class="material-grid">
            @foreach($bookmarks as $bm)
                @php $item = $bm->materi; @endphp
                <div class="material-card">
                    <div class="material-card-accent"></div>
                    <div class="material-card-body">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;flex-wrap:wrap;">
                            <span class="badge badge-sky">{{ $item->mataPelajaran->nama_mapel ?? 'Umum' }}</span>
                            @if($bm->is_completed)
                                <span class="badge badge-emerald">Selesai</span>
                            @else
                                <span class="badge badge-gold">Tersimpan</span>
                            @endif
                        </div>

                        <h3 class="material-card-title">
                            <a href="{{ route('siswa.materi.show', $item) }}">{{ $item->judul }}</a>
                        </h3>
                        <p class="material-card-desc">{{ $item->deskripsi ?: 'Materi pembelajaran siap dipelajari.' }}</p>

                        <div style="font-size:12px;color:var(--text-muted);margin-top:auto;">
                            Guru: {{ $item->user->name ?? '-' }} &middot; {{ $item->files->count() }} lampiran
                        </div>
                    </div>
                    <div class="material-card-footer">
                        <form action="{{ route('siswa.materi.bookmark', $item) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Hapus Bookmark</button>
                        </form>
                        <a href="{{ route('siswa.materi.show', $item) }}" class="btn btn-primary btn-sm">Pelajari</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="panel">
            <div class="empty-state">
                <h3>Belum Ada Materi Tersimpan</h3>
                <p>Klik tombol <strong>Simpan Bookmark</strong> saat mempelajari materi agar mudah ditemukan kembali di sini.</p>
                <a href="{{ route('siswa.materi.index') }}" class="btn btn-primary" style="margin-top:10px;">Jelajahi Katalog Materi</a>
            </div>
        </div>
    @endif
</x-dashboard-layout>
