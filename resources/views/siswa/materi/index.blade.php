<x-dashboard-layout title="Katalog Materi Pembelajaran" subtitle="Cari dan pelajari materi berdasarkan mata pelajaran, kategori, atau popularitas">
    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Eksplorasi Materi Belajar</h3>
                <p class="panel-subtitle">Temukan modul, video, kuis latihan, dan ruang diskusi</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="{{ route('siswa.bookmarks.index') }}" class="btn btn-outline btn-sm">Materi Tersimpan</a>
                <a href="{{ route('siswa.progres.index') }}" class="btn btn-gold btn-sm">Progres Saya</a>
            </div>
        </div>

        <div class="panel-body">
            <form method="GET" action="{{ route('siswa.materi.index') }}" class="filter-bar">
                <input type="text" name="search" class="form-control" style="max-width:240px;" placeholder="Cari judul materi..." value="{{ request('search') }}">

                <select name="mapel_id" class="form-select" style="max-width:200px;">
                    <option value="">Semua Mata Pelajaran</option>
                    @foreach($mapelList as $mapel)
                        <option value="{{ $mapel->id }}" {{ (string) request('mapel_id') === (string) $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }} ({{ $mapel->materi_count }})
                        </option>
                    @endforeach
                </select>

                <select name="kategori_id" class="form-select" style="max-width:180px;">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ (string) request('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }} ({{ $kat->materi_count }})
                        </option>
                    @endforeach
                </select>

                <select name="sort" class="form-select" style="max-width:155px;">
                    <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="terpopuler" {{ $sort === 'terpopuler' ? 'selected' : '' }}>Terpopuler</option>
                </select>

                <button type="submit" class="btn btn-primary">Terapkan</button>

                @if(request()->filled('search') || request()->filled('mapel_id') || request()->filled('kategori_id') || $sort !== 'terbaru')
                    <a href="{{ route('siswa.materi.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>

            @if($materi->count())
                <div class="material-grid">
                    @foreach($materi as $item)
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

                                <p class="material-card-desc">{{ $item->deskripsi ?: 'Klik pelajari untuk membuka penjelasan dan file lampiran.' }}</p>

                                <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:8px;">
                                    <span class="badge badge-slate">{{ $item->files->count() }} file</span>
                                    @if(isset($item->kuis_soals_count) && $item->kuis_soals_count > 0)
                                        <span class="badge badge-gold">{{ $item->kuis_soals_count }} soal kuis</span>
                                    @endif
                                </div>

                                <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted);margin-top:auto;">
                                    <span>Guru: {{ $item->user->name ?? '-' }}</span>
                                    <span>{{ $item->created_at?->format('d M Y') }}</span>
                                </div>
                            </div>

                            <div class="material-card-footer">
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
                                <a href="{{ route('siswa.materi.show', $item) }}" class="btn btn-primary btn-sm">Pelajari</a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($materi->hasPages())
                    <div class="pagination-wrap" style="margin-top:22px;">
                        {{ $materi->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <h3>Materi Tidak Ditemukan</h3>
                    <p>Coba ubah kata kunci pencarian atau pilih mata pelajaran lain.</p>
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
