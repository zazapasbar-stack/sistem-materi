@php
    $routePrefix = $isAdmin ? 'admin' : 'guru';
@endphp

<x-dashboard-layout title="{{ $isAdmin ? 'Kelola Semua Materi' : 'Materi Pembelajaran' }}" subtitle="Kelola modul, lampiran file, soal kuis, serta duplikasi materi">
    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">{{ $isAdmin ? 'Repositori Materi Sistem' : 'Katalog Materi Pembelajaran' }}</h3>
                <p class="panel-subtitle">Saring berdasarkan kata kunci, mata pelajaran, atau kategori</p>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                @if(!$isAdmin)
                    <a href="{{ route('guru.materi.index', ['scope' => 'saya']) }}" class="btn btn-sm {{ $scope !== 'semua' ? 'btn-primary' : 'btn-outline' }}">Materi Saya</a>
                    <a href="{{ route('guru.materi.index', ['scope' => 'semua']) }}" class="btn btn-sm {{ $scope === 'semua' ? 'btn-primary' : 'btn-outline' }}">Semua Guru</a>
                @endif
                <a href="{{ route($routePrefix . '.materi.create') }}" class="btn btn-gold">+ Upload Materi</a>
            </div>
        </div>

        <div class="panel-body">
            <form method="GET" action="{{ route($routePrefix . '.materi.index') }}" class="filter-bar">
                @if(!$isAdmin)
                    <input type="hidden" name="scope" value="{{ $scope }}">
                @endif

                <input type="text" name="search" class="form-control" style="max-width:260px;" placeholder="Cari judul atau deskripsi..." value="{{ request('search') }}">

                <select name="mapel_id" class="form-select" style="max-width:210px;">
                    <option value="">Semua Mata Pelajaran</option>
                    @foreach($mapelList as $mapel)
                        <option value="{{ $mapel->id }}" {{ (string) request('mapel_id') === (string) $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>

                <select name="kategori_id" class="form-select" style="max-width:190px;">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}" {{ (string) request('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary">Filter</button>

                @if(request()->filled('search') || request()->filled('mapel_id') || request()->filled('kategori_id'))
                    <a href="{{ route($routePrefix . '.materi.index', $isAdmin ? [] : ['scope' => $scope]) }}" class="btn btn-outline">Reset</a>
                @endif
            </form>

            @if($materi->count())
                <div class="material-grid">
                    @foreach($materi as $item)
                        @php
                            $canModify = $isAdmin || (int) $item->user_id === (int) auth()->id();
                        @endphp
                        <div class="material-card">
                            <div class="material-card-accent"></div>
                            <div class="material-card-body">
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;flex-wrap:wrap;">
                                    <span class="badge badge-sky">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</span>
                                    <span class="badge badge-indigo">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                                </div>

                                <h3 class="material-card-title">
                                    <a href="{{ route($routePrefix . '.materi.show', $item) }}">{{ $item->judul }}</a>
                                </h3>

                                <p class="material-card-desc">{{ $item->deskripsi ?: 'Belum ada deskripsi materi.' }}</p>

                                <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px;">
                                    <span class="badge badge-slate">{{ $item->files->count() }} file</span>
                                    @if(isset($item->kuis_soals_count))
                                        <span class="badge badge-gold">{{ $item->kuis_soals_count }} soal kuis</span>
                                    @endif
                                    @if(isset($item->diskusi_count))
                                        <span class="badge badge-emerald">{{ $item->diskusi_count }} diskusi</span>
                                    @endif
                                </div>

                                <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted);margin-top:auto;">
                                    <span>Oleh: {{ $item->user->name ?? '-' }}</span>
                                    <span>{{ $item->created_at?->format('d M Y') }}</span>
                                </div>
                            </div>

                            <div class="material-card-footer">
                                <a href="{{ route($routePrefix . '.materi.show', $item) }}" class="btn btn-outline btn-sm">Buka</a>

                                @if($canModify)
                                    <div style="display:flex;gap:5px;flex-wrap:wrap;">
                                        <a href="{{ route($routePrefix . '.materi.kuis.manage', $item) }}" class="btn btn-emerald btn-sm">Kuis</a>
                                        <a href="{{ route($routePrefix . '.materi.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route($routePrefix . '.materi.duplicate', $item) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline btn-sm" title="Duplikasi Materi">Salin</button>
                                        </form>
                                        <form action="{{ route($routePrefix . '.materi.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus materi beserta seluruh file lampirannya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                @endif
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
                    <div class="empty-state-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <h3>Belum Ada Materi Pembelajaran</h3>
                    <p>Silakan unggah materi baru atau ubah kata kunci filter Anda.</p>
                    <a href="{{ route($routePrefix . '.materi.create') }}" class="btn btn-primary" style="margin-top:12px;">+ Upload Materi Baru</a>
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
