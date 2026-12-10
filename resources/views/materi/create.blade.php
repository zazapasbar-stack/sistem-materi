@php
    $routePrefix = $isAdmin ? 'admin' : 'guru';
@endphp

<x-dashboard-layout title="Upload Materi Pembelajaran" subtitle="Publikasikan materi ajar baru beserta lampiran multi-file">
    <div class="panel" style="max-width:840px;">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Formulir Upload Materi</h3>
                <p class="panel-subtitle">Dukung PDF, Word, PowerPoint, Excel, Gambar, Video, Audio, hingga arsip ZIP (maks. 25 MB/file).</p>
            </div>
            <a href="{{ route($routePrefix . '.materi.index') }}" class="btn btn-outline btn-sm">Kembali</a>
        </div>

        <div class="panel-body">
            @if($mapelList->isEmpty() || $kategoriList->isEmpty())
                <div class="alert alert-error">
                    <span>Data Mata Pelajaran atau Kategori masih kosong. {{ $isAdmin ? 'Silakan tambahkan terlebih dahulu sebelum mengunggah materi.' : 'Hubungi Administrator untuk menambahkan Mata Pelajaran / Kategori.' }}</span>
                </div>
            @endif

            <form action="{{ route($routePrefix . '.materi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label">Judul Materi</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="Contoh: Pengenalan Basis Data Relasional" required>
                    @error('judul') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="grid-2" style="margin-bottom:0;">
                    <div class="form-group">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($mapelList as $mapel)
                                <option value="{{ $mapel->id }}" {{ (string) old('mapel_id') === (string) $mapel->id ? 'selected' : '' }}>
                                    {{ $mapel->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                        @error('mapel_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kategori Materi</label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->id }}" {{ (string) old('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi / Ringkasan Materi</label>
                    <textarea name="deskripsi" class="form-textarea" rows="5" placeholder="Tuliskan penjelasan materi, tujuan pembelajaran, atau instruksi untuk siswa...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Lampiran File Materi (Bisa pilih beberapa file sekaligus)</label>
                    <div class="dropzone" data-dropzone data-preview-id="upload-preview-list">
                        <input type="file" name="files[]" multiple style="display:none;" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png,.gif,.webp,.mp4,.webm,.mp3,.wav,.zip,.rar">
                        <div style="font-weight:700;font-size:15px;margin-bottom:4px;">Klik atau seret file ke area ini</div>
                        <div style="font-size:12.5px;color:var(--text-muted);">Mendukung PDF, DOCX, PPTX, XLSX, JPG/PNG, MP4, MP3, ZIP (maks. 25 MB per file)</div>
                    </div>
                    <div id="upload-preview-list" class="file-chip-list"></div>
                    @error('files.*') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="display:flex;gap:10px;margin-top:22px;">
                    <button type="submit" class="btn btn-primary">Publikasikan Materi</button>
                    <a href="{{ route($routePrefix . '.materi.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>
