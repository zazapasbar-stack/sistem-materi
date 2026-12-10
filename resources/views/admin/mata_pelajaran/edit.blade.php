<x-dashboard-layout title="Edit Mata Pelajaran" subtitle="Perbarui informasi mata pelajaran">
    <div class="panel" style="max-width:720px;">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Edit: {{ $mataPelajaran->nama_mapel }}</h3>
                <p class="panel-subtitle">Perbarui nama atau deskripsi mata pelajaran.</p>
            </div>
            <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-outline btn-sm">Kembali</a>
        </div>

        <div class="panel-body">
            <form action="{{ route('admin.mata-pelajaran.update', $mataPelajaran->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" class="form-control" value="{{ old('nama_mapel', $mataPelajaran->nama_mapel) }}" required>
                    @error('nama_mapel') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-textarea" rows="4">{{ old('deskripsi', $mataPelajaran->deskripsi) }}</textarea>
                    @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>
