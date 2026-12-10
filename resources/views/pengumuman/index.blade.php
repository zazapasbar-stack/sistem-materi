<x-dashboard-layout title="Papan Pengumuman Akademik" subtitle="Informasi penting, agenda kelas, dan pembaruan pembelajaran">
    @if(!$ready)
        <div class="alert alert-error">
            <span>Tabel <code>pengumumans</code> belum tersedia di database. Jalankan <code>php artisan migrate</code> untuk mengaktifkan fitur pengumuman.</span>
        </div>
    @endif

    @if($canManage && $ready)
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Buat Pengumuman Baru</h3>
                    <p class="panel-subtitle">Bagikan informasi ke seluruh pengguna, khusus guru, atau khusus siswa</p>
                </div>
            </div>
            <div class="panel-body">
                <form action="{{ route('pengumuman.store') }}" method="POST">
                    @csrf
                    <div class="grid-2" style="margin-bottom:0;">
                        <div class="form-group">
                            <label class="form-label">Judul Pengumuman</label>
                            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="Contoh: Jadwal Pengumpulan Tugas Modul 3" required>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div class="form-group">
                                <label class="form-label">Tipe</label>
                                <select name="tipe" class="form-select">
                                    <option value="info">Informasi</option>
                                    <option value="penting">Penting</option>
                                    <option value="agenda">Agenda</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Target Penerima</label>
                                <select name="target_role" class="form-select">
                                    <option value="semua">Semua Pengguna</option>
                                    <option value="siswa">Khusus Siswa</option>
                                    <option value="guru">Khusus Guru</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Isi Pengumuman</label>
                        <textarea name="isi" class="form-textarea" rows="3" placeholder="Tuliskan detail pengumuman..." required>{{ old('isi') }}</textarea>
                    </div>

                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                        <label style="display:inline-flex;align-items:center;gap:8px;font-size:13.5px;font-weight:600;cursor:pointer;">
                            <input type="checkbox" name="is_pinned" value="1" style="accent-color:var(--accent);">
                            <span>Sematkan di bagian atas Dashboard</span>
                        </label>
                        <button type="submit" class="btn btn-gold">Publikasikan Pengumuman</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Daftar Pengumuman</h3>
                <p class="panel-subtitle">Informasi terbaru yang disematkan dan dipublikasikan</p>
            </div>
        </div>
        <div class="panel-body">
            @forelse($pengumumans as $item)
                @php
                    $tipeBadge = match($item->tipe) {
                        'penting' => 'badge-rose',
                        'agenda' => 'badge-amber',
                        default => 'badge-sky',
                    };
                @endphp
                <div style="border:1px solid {{ $item->is_pinned ? 'rgba(212,175,55,0.55)' : 'var(--border)' }};border-radius:16px;padding:18px 20px;margin-bottom:14px;background:{{ $item->is_pinned ? 'linear-gradient(90deg,var(--gold-soft),transparent)' : 'var(--bg-subtle)' }};">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:10px;">
                        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                            @if($item->is_pinned)
                                <span class="badge badge-gold">Disematkan</span>
                            @endif
                            <span class="badge {{ $tipeBadge }}">{{ ucfirst($item->tipe) }}</span>
                            <span class="badge badge-slate">Target: {{ ucfirst($item->target_role) }}</span>
                        </div>

                        @if($role === 'admin' || (int) $item->user_id === (int) auth()->id())
                            <div style="display:flex;gap:6px;">
                                <form action="{{ route('pengumuman.pin', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline btn-sm">{{ $item->is_pinned ? 'Lepas Semat' : 'Sematkan' }}</button>
                                </form>
                                <form action="{{ route('pengumuman.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <h3 style="margin:0 0 6px;font-size:17px;font-weight:700;">{{ $item->judul }}</h3>
                    <p style="margin:0 0 10px;color:var(--text-secondary);white-space:pre-line;font-size:14px;">{{ $item->isi }}</p>
                    <div style="font-size:12px;color:var(--text-muted);">
                        Diposting oleh <strong>{{ $item->user->name ?? '-' }}</strong> &middot; {{ $item->created_at?->format('d M Y, H:i') }}
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <h3>Belum Ada Pengumuman</h3>
                    <p>Pengumuman akademik dari Administrator maupun Guru akan muncul di sini.</p>
                </div>
            @endforelse

            @if($ready && method_exists($pengumumans, 'hasPages') && $pengumumans->hasPages())
                <div class="pagination-wrap" style="margin-top:16px;">
                    {{ $pengumumans->links() }}
                </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
