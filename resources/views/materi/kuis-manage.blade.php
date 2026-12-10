@php
    $routePrefix = $isAdmin ? 'admin' : 'guru';
@endphp

<x-dashboard-layout title="Kelola Kuis: {{ $materi->judul }}" subtitle="Buat soal latihan pilihan ganda dan pantau nilai siswa">
    <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <a href="{{ route($routePrefix . '.materi.show', $materi) }}" class="btn btn-outline btn-sm">&larr; Kembali ke Materi</a>
        <span class="badge badge-gold">{{ $soals->count() }} Soal Aktif</span>
    </div>

    @if(!$ready)
        <div class="alert alert-error">
            <span>Tabel kuis belum dimigrasi. Jalankan <code>php artisan migrate</code> untuk mengaktifkan fitur kuis interaktif.</span>
        </div>
    @else
        <div class="grid-3-2">
            <!-- Form Tambah Soal -->
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3 class="panel-title">Tambah Soal Latihan</h3>
                        <p class="panel-subtitle">Siswa akan langsung mendapatkan skor dan pembahasan setelah mengerjakan</p>
                    </div>
                </div>
                <div class="panel-body">
                    <form action="{{ route($routePrefix . '.materi.kuis.store', $materi) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Pertanyaan</label>
                            <textarea name="pertanyaan" class="form-textarea" rows="3" placeholder="Tuliskan pertanyaan kuis..." required>{{ old('pertanyaan') }}</textarea>
                        </div>

                        <div class="grid-2" style="margin-bottom:0;">
                            <div class="form-group">
                                <label class="form-label">Opsi A</label>
                                <input type="text" name="opsi_a" class="form-control" value="{{ old('opsi_a') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Opsi B</label>
                                <input type="text" name="opsi_b" class="form-control" value="{{ old('opsi_b') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Opsi C</label>
                                <input type="text" name="opsi_c" class="form-control" value="{{ old('opsi_c') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Opsi D</label>
                                <input type="text" name="opsi_d" class="form-control" value="{{ old('opsi_d') }}" required>
                            </div>
                        </div>

                        <div class="grid-2" style="margin-bottom:0;">
                            <div class="form-group">
                                <label class="form-label">Kunci Jawaban Benar</label>
                                <select name="jawaban_benar" class="form-select" required>
                                    <option value="A">Opsi A</option>
                                    <option value="B">Opsi B</option>
                                    <option value="C">Opsi C</option>
                                    <option value="D">Opsi D</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Pembahasan (Opsional)</label>
                                <input type="text" name="pembahasan" class="form-control" value="{{ old('pembahasan') }}" placeholder="Penjelasan singkat jawaban benar">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Soal Kuis</button>
                    </form>
                </div>
            </div>

            <!-- Rekap Nilai Siswa -->
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3 class="panel-title">Riwayat Nilai Siswa</h3>
                        <p class="panel-subtitle">20 pengerjaan terbaru pada materi ini</p>
                    </div>
                </div>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Benar</th>
                                <th>Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($hasils as $hasil)
                                <tr>
                                    <td>
                                        <div style="font-weight:600;">{{ $hasil->user->name ?? '-' }}</div>
                                        <div style="font-size:11.5px;color:var(--text-muted);">{{ $hasil->created_at?->diffForHumans() }}</div>
                                    </td>
                                    <td>{{ $hasil->jumlah_benar }}/{{ $hasil->total_soal }}</td>
                                    <td><span class="badge {{ $hasil->skor >= 75 ? 'badge-emerald' : 'badge-amber' }}">{{ $hasil->skor }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada siswa yang mengerjakan kuis ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Daftar Soal -->
        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">Daftar Soal Terdaftar ({{ $soals->count() }})</h3>
            </div>
            <div class="panel-body">
                @forelse($soals as $soal)
                    <div class="quiz-question-card">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
                            <div style="font-weight:700;font-size:15px;">{{ $loop->iteration }}. {{ $soal->pertanyaan }}</div>
                            <form action="{{ route($routePrefix . '.kuis.soal.destroy', $soal) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:8px;margin-top:10px;font-size:13px;">
                            <div><strong>A.</strong> {{ $soal->opsi_a }}</div>
                            <div><strong>B.</strong> {{ $soal->opsi_b }}</div>
                            <div><strong>C.</strong> {{ $soal->opsi_c }}</div>
                            <div><strong>D.</strong> {{ $soal->opsi_d }}</div>
                        </div>
                        <div style="margin-top:10px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                            <span class="badge badge-emerald">Kunci: {{ $soal->jawaban_benar }}</span>
                            @if($soal->pembahasan)
                                <span style="font-size:12.5px;color:var(--text-muted);">Pembahasan: {{ $soal->pembahasan }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state" style="padding:26px;">
                        <h3>Belum Ada Soal</h3>
                        <p>Tambahkan soal latihan di atas agar siswa dapat menguji pemahaman mereka.</p>
                    </div>
                @endforelse
            </div>
        </div>
    @endif
</x-dashboard-layout>
