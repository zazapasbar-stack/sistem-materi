<x-dashboard-layout title="Tambah Mata Pelajaran" subtitle="Buat mata pelajaran baru untuk pengelompokan materi ajar">
    <div class="panel" style="max-width:720px;">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Formulir Mata Pelajaran</h3>
                <p class="panel-subtitle">Masukkan nama mata pelajaran beserta deskripsi singkat.</p>
            </div>
            <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-outline btn-sm">Kembali</a>
        </div>

        <div class="panel-body">
            <form action="{{ route('admin.mata-pelajaran.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" class="form-control" value="{{ old('nama_mapel') }}" placeholder="Contoh: Pemrograman Web" required>
                    @error('nama_mapel') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-textarea" rows="4" placeholder="Tuliskan deskripsi singkat mata pelajaran...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary">Simpan Mata Pelajaran</button>
                    <a href="{{ route('admin.mata-pelajaran.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>
