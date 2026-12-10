@php
    $routePrefix = $isAdmin ? 'admin' : 'guru';
@endphp

<x-dashboard-layout title="Edit Materi Pembelajaran" subtitle="Perbarui detail materi atau tambah/hapus lampiran file">
    <div class="panel" style="max-width:860px;">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Edit: {{ $materi->judul }}</h3>
                <p class="panel-subtitle">Perubahan akan langsung terlihat oleh siswa.</p>
            </div>
            <a href="{{ route($routePrefix . '.materi.index') }}" class="btn btn-outline btn-sm">Kembali</a>
        </div>

        <div class="panel-body">
            <form action="{{ route($routePrefix . '.materi.update', $materi) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Judul Materi</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $materi->judul) }}" required>
                    @error('judul') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="grid-2" style="margin-bottom:0;">
                    <div class="form-group">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" required>
                            @foreach($mapelList as $mapel)
                                <option value="{{ $mapel->id }}" {{ (string) old('mapel_id', $materi->mapel_id) === (string) $mapel->id ? 'selected' : '' }}>
                                    {{ $mapel->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                        @error('mapel_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kategori Materi</label>
                        <select name="kategori_id" class="form-select" required>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->id }}" {{ (string) old('kategori_id', $materi->kategori_id) === (string) $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Materi</label>
                    <textarea name="deskripsi" class="form-textarea" rows="5">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                    @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Tambah Lampiran Baru (Opsional)</label>
                    <div class="dropzone" data-dropzone data-preview-id="edit-preview-list">
                        <input type="file" name="files[]" multiple style="display:none;" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.webp,.mp4,.webm,.mp3,.wav,.zip,.rar">
                        <div style="font-weight:700;font-size:15px;margin-bottom:4px;">Klik atau seret file tambahan ke sini</div>
                        <div style="font-size:12.5px;color:var(--text-muted);">File baru akan ditambahkan ke lampiran yang sudah ada</div>
                    </div>
                    <div id="edit-preview-list" class="file-chip-list"></div>
                    @error('files.*') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="display:flex;gap:10px;margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route($routePrefix . '.materi.show', $materi) }}" class="btn btn-outline">Lihat Materi</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Lampiran saat ini -->
    <div class="panel" style="max-width:860px;">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Lampiran File Saat Ini ({{ $materi->files->count() }})</h3>
                <p class="panel-subtitle">Kelola file yang sudah terhubung dengan materi ini</p>
            </div>
        </div>
        <div class="panel-body">
            @forelse($materi->files as $file)
                <div class="file-chip" style="margin-bottom:8px;">
                    <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                        <span class="badge badge-indigo">{{ strtoupper($file->extension) }}</span>
                        <div style="min-width:0;">
                            <div style="font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $file->nama_file }}</div>
                            <div style="font-size:12px;color:var(--text-muted);">Ukuran: {{ $file->formatted_size }}</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:6px;flex-shrink:0;">
                        <a href="{{ route('files.download', $file) }}" class="btn btn-outline btn-sm">Unduh</a>
                        <form action="{{ route($routePrefix . '.materi.files.destroy', $file) }}" method="POST" onsubmit="return confirm('Hapus file lampiran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p style="color:var(--text-muted);margin:0;font-size:13.5px;">Belum ada file lampiran pada materi ini.</p>
            @endforelse
        </div>
    </div>
</x-dashboard-layout>
