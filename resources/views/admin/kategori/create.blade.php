<x-dashboard-layout title="Tambah Kategori Materi" subtitle="Buat kategori baru untuk mengelompokkan materi ajar">
    <div class="panel" style="max-width:720px;">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Formulir Kategori Baru</h3>
                <p class="panel-subtitle">Masukkan nama dan keterangan kategori materi.</p>
            </div>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline btn-sm">Kembali</a>
        </div>

        <div class="panel-body">
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" value="{{ old('nama_kategori') }}" placeholder="Contoh: Modul Praktikum" required>
                    @error('nama_kategori') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-textarea" rows="4" placeholder="Tuliskan deskripsi kategori...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>
