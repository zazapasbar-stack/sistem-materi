<x-dashboard-layout title="Mata Pelajaran" subtitle="Pilih mata pelajaran untuk melihat materi pembelajaran yang tersedia">
    @if($mapelList->count())
        <div class="material-grid">
            @foreach($mapelList as $mapel)
                <div class="material-card">
                    <div class="material-card-accent"></div>
                    <div class="material-card-body">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span class="badge badge-indigo">{{ $mapel->materi_count }} Materi</span>
                        </div>

                        <h3 class="material-card-title">{{ $mapel->nama_mapel }}</h3>
                        <p class="material-card-desc">{{ $mapel->deskripsi ?: 'Kumpulan bahan ajar untuk mata pelajaran ' . $mapel->nama_mapel . '.' }}</p>

                        @if($mapel->materi->count())
                            <div style="border-top:1px solid var(--border);padding-top:10px;margin-top:6px;">
                                <div style="font-size:11.5px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:6px;">Materi Terbaru</div>
                                @foreach($mapel->materi as $m)
                                    <a href="{{ route('siswa.materi.show', $m) }}" style="display:block;font-size:13px;padding:4px 0;color:var(--accent);font-weight:600;">
                                        &bull; {{ $m->judul }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="material-card-footer">
                        <a href="{{ route('siswa.materi.index', ['mapel_id' => $mapel->id]) }}" class="btn btn-primary btn-sm" style="width:100%;">
                            Buka Semua Materi ({{ $mapel->materi_count }})
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="panel">
            <div class="empty-state">
                <h3>Belum Ada Mata Pelajaran</h3>
                <p>Daftar mata pelajaran belum ditambahkan oleh Administrator.</p>
            </div>
        </div>
    @endif
</x-dashboard-layout>
