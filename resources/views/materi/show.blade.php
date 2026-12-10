@php
    $role = auth()->user()->role;
    $routePrefix = $role === 'admin' ? 'admin' : ($role === 'guru' ? 'guru' : 'siswa');
    $canModify = $role === 'admin' || ($role === 'guru' && (int) $materi->user_id === (int) auth()->id());
    $quizReview = session('quiz_review');
@endphp

<x-dashboard-layout title="{{ $materi->judul }}" subtitle="Detail materi, preview lampiran, kuis interaktif, dan forum diskusi">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
        <a href="{{ route($routePrefix . '.materi.index') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Daftar Materi</a>

        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            @if($role === 'siswa' && $progressReady)
                <form action="{{ route('siswa.materi.bookmark', $materi) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $studentProgress?->is_bookmarked ? 'btn-gold' : 'btn-outline' }}">
                        {{ $studentProgress?->is_bookmarked ? 'Tersimpan di Bookmark' : 'Simpan Bookmark' }}
                    </button>
                </form>

                <form action="{{ route('siswa.materi.complete', $materi) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $studentProgress?->is_completed ? 'btn-emerald' : 'btn-primary' }}">
                        {{ $studentProgress?->is_completed ? 'Sudah Dipelajari ✓' : 'Tandai Selesai Dipelajari' }}
                    </button>
                </form>
            @endif

            @if($canModify)
                <a href="{{ route($routePrefix . '.materi.kuis.manage', $materi) }}" class="btn btn-gold btn-sm">Kelola Kuis ({{ $kuisSoals->count() }})</a>
                <a href="{{ route($routePrefix . '.materi.edit', $materi) }}" class="btn btn-warning btn-sm">Edit Materi</a>
            @endif
        </div>
    </div>

    <div class="grid-3-2">
        <div>
            <!-- Detail Materi -->
            <div class="panel">
                <div class="material-card-accent"></div>
                <div class="panel-body">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
                        <span class="badge badge-sky">{{ $materi->mataPelajaran->nama_mapel ?? 'Umum' }}</span>
                        <span class="badge badge-indigo">{{ $materi->kategori->nama_kategori ?? 'Materi' }}</span>
                        <span class="badge badge-slate">{{ $materi->files->count() }} Lampiran</span>
                        <span class="badge badge-gold">{{ $viewCount }} Dilihat &middot; {{ $downloadCount }} Unduhan</span>
                    </div>

                    <h2 style="margin:0 0 10px;font-size:23px;font-weight:800;">{{ $materi->judul }}</h2>

                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:18px;">
                        Diunggah oleh <strong style="color:var(--text-primary);">{{ $materi->user->name ?? '-' }}</strong>
                        &middot; {{ $materi->created_at?->format('d M Y, H:i') }}
                    </div>

                    <div style="padding:16px;border-radius:14px;background:var(--bg-subtle);border:1px solid var(--border);line-height:1.7;font-size:14.5px;white-space:pre-line;">{{ $materi->deskripsi ?: 'Tidak ada deskripsi tambahan untuk materi ini.' }}</div>
                </div>
            </div>

            <!-- Lampiran & Preview -->
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3 class="panel-title">Lampiran &amp; Preview File ({{ $materi->files->count() }})</h3>
                        <p class="panel-subtitle">PDF, gambar, audio, dan video dapat diputar langsung di halaman ini</p>
                    </div>
                </div>
                <div class="panel-body">
                    @forelse($materi->files as $file)
                        <div style="border:1px solid var(--border);border-radius:14px;padding:16px;margin-bottom:16px;background:var(--bg-subtle);">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:{{ $file->isPreviewable() ? '14px' : '0' }};">
                                <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                                    <span class="badge badge-indigo">{{ strtoupper($file->extension) }}</span>
                                    <div style="min-width:0;">
                                        <div style="font-weight:700;font-size:14px;word-break:break-word;">{{ $file->nama_file }}</div>
                                        <div style="font-size:12px;color:var(--text-muted);">Ukuran: {{ $file->formatted_size }}</div>
                                    </div>
                                </div>

                                <div style="display:flex;gap:8px;">
                                    @if($file->isPreviewable())
                                        <a href="{{ route('files.preview', $file) }}" target="_blank" class="btn btn-outline btn-sm">Buka Tab Baru</a>
                                    @endif
                                    <a href="{{ route('files.download', $file) }}" class="btn btn-primary btn-sm">Unduh File</a>
                                </div>
                            </div>

                            @if($file->file_category === 'pdf')
                                <iframe src="{{ route('files.preview', $file) }}" style="width:100%;height:480px;border:1px solid var(--border);border-radius:10px;background:#fff;"></iframe>
                            @elseif($file->file_category === 'image')
                                <div style="text-align:center;">
                                    <img src="{{ route('files.preview', $file) }}" alt="{{ $file->nama_file }}" style="max-width:100%;max-height:460px;border-radius:10px;border:1px solid var(--border);">
                                </div>
                            @elseif($file->file_category === 'video')
                                <video controls style="width:100%;max-height:460px;border-radius:10px;background:#000;">
                                    <source src="{{ route('files.preview', $file) }}">
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            @elseif($file->file_category === 'audio')
                                <audio controls style="width:100%;">
                                    <source src="{{ route('files.preview', $file) }}">
                                    Browser Anda tidak mendukung pemutaran audio.
                                </audio>
                            @endif
                        </div>
                    @empty
                        <div class="empty-state" style="padding:24px 16px;">
                            <h3>Belum Ada File Lampiran</h3>
                            <p>Materi ini berisi ringkasan teks tanpa file unduhan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Kuis Latihan Interaktif -->
            @if($kuisReady && ($kuisSoals->count() || $canModify))
                <div class="panel" id="kuis-section">
                    <div class="panel-header">
                        <div>
                            <h3 class="panel-title">Kuis Latihan Pemahaman ({{ $kuisSoals->count() }} Soal)</h3>
                            <p class="panel-subtitle">Uji pemahaman Anda setelah mempelajari materi ini</p>
                        </div>
                        <div style="display:flex;gap:8px;align-items:center;">
                            @if($latestKuisHasil)
                                <span class="badge badge-gold">Skor Terakhir: {{ $latestKuisHasil->skor }}/100</span>
                            @endif
                            @if($canModify)
                                <a href="{{ route($routePrefix . '.materi.kuis.manage', $materi) }}" class="btn btn-outline btn-sm">+ Atur Soal Kuis</a>
                            @endif
                        </div>
                    </div>
                    <div class="panel-body">
                        @if($kuisSoals->count())
                            <form action="{{ route('materi.kuis.submit', $materi) }}" method="POST">
                                @csrf
                                @foreach($kuisSoals as $soal)
                                    @php
                                        $rev = $quizReview[$soal->id] ?? null;
                                    @endphp
                                    <div class="quiz-question-card">
                                        <div style="font-weight:700;font-size:14.5px;margin-bottom:8px;">
                                            {{ $loop->iteration }}. {{ $soal->pertanyaan }}
                                        </div>

                                        @foreach(['A' => $soal->opsi_a, 'B' => $soal->opsi_b, 'C' => $soal->opsi_c, 'D' => $soal->opsi_d] as $optKey => $optText)
                                            @php
                                                $checked = $rev && $rev['chosen'] === $optKey;
                                            @endphp
                                            <label class="quiz-option">
                                                <input type="radio" name="jawaban[{{ $soal->id }}]" value="{{ $optKey }}" {{ $checked ? 'checked' : '' }} required style="accent-color:var(--accent);">
                                                <span><strong>{{ $optKey }}.</strong> {{ $optText }}</span>
                                            </label>
                                        @endforeach

                                        @if($rev)
                                            <div style="margin-top:10px;padding:10px 12px;border-radius:10px;background:{{ $rev['is_correct'] ? 'var(--emerald-soft)' : 'var(--rose-soft)' }};color:{{ $rev['is_correct'] ? 'var(--emerald)' : 'var(--rose)' }};font-size:13px;">
                                                <strong>{{ $rev['is_correct'] ? 'Benar!' : 'Kurang tepat. Kunci: ' . $rev['correct'] }}</strong>
                                                @if($soal->pembahasan)
                                                    <div style="margin-top:3px;color:var(--text-primary);">{{ $soal->pembahasan }}</div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach

                                <button type="submit" class="btn btn-gold">Kirim Jawaban Kuis</button>
                            </form>
                        @else
                            <p style="color:var(--text-muted);margin:0;font-size:13.5px;">Belum ada soal kuis untuk materi ini. Klik <strong>+ Atur Soal Kuis</strong> untuk menambahkan.</p>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Forum Diskusi & Tanya Jawab -->
            <div class="panel" id="diskusi-section">
                <div class="panel-header">
                    <div>
                        <h3 class="panel-title">Forum Diskusi &amp; Tanya Jawab ({{ $diskusiList->count() }})</h3>
                        <p class="panel-subtitle">Ajukan pertanyaan atau diskusikan topik materi bersama guru dan teman</p>
                    </div>
                </div>
                <div class="panel-body">
                    @if($diskusiReady)
                        <form action="{{ route('materi.diskusi.store', $materi) }}" method="POST" style="margin-bottom:20px;">
                            @csrf
                            <div class="form-group" style="margin-bottom:10px;">
                                <textarea name="komentar" class="form-textarea" rows="3" placeholder="Tulis pertanyaan atau tanggapan Anda tentang materi ini..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Kirim Komentar</button>
                        </form>

                        @forelse($diskusiList as $comment)
                            @php
                                $cRole = $comment->user->role ?? 'siswa';
                                $cBadge = match($cRole) {
                                    'admin' => 'badge-rose',
                                    'guru' => 'badge-gold',
                                    default => 'badge-emerald',
                                };
                            @endphp
                            <div class="comment-card">
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px;">
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <strong>{{ $comment->user->name ?? '-' }}</strong>
                                        <span class="badge {{ $cBadge }}">{{ ucfirst($cRole) }}</span>
                                        <span style="font-size:12px;color:var(--text-muted);">{{ $comment->created_at?->diffForHumans() }}</span>
                                    </div>
                                    @if($role === 'admin' || (int) $comment->user_id === (int) auth()->id() || ($role === 'guru' && (int) $materi->user_id === (int) auth()->id()))
                                        <form action="{{ route('diskusi.destroy', $comment) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                                <div style="font-size:13.5px;white-space:pre-line;">{{ $comment->komentar }}</div>

                                <!-- Balasan -->
                                @foreach($comment->replies as $reply)
                                    @php
                                        $rRole = $reply->user->role ?? 'siswa';
                                        $rBadge = $rRole === 'guru' ? 'badge-gold' : ($rRole === 'admin' ? 'badge-rose' : 'badge-emerald');
                                    @endphp
                                    <div class="comment-reply">
                                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px;">
                                            <div style="display:flex;align-items:center;gap:6px;">
                                                <strong style="font-size:13px;">{{ $reply->user->name ?? '-' }}</strong>
                                                <span class="badge {{ $rBadge }}">{{ ucfirst($rRole) }}</span>
                                                <span style="font-size:11.5px;color:var(--text-muted);">{{ $reply->created_at?->diffForHumans() }}</span>
                                            </div>
                                            @if($role === 'admin' || (int) $reply->user_id === (int) auth()->id())
                                                <form action="{{ route('diskusi.destroy', $reply) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="background:none;border:none;color:var(--rose);cursor:pointer;font-size:12px;font-weight:600;">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                        <div style="font-size:13px;">{{ $reply->komentar }}</div>
                                    </div>
                                @endforeach

                                <!-- Form Balas -->
                                <form action="{{ route('materi.diskusi.store', $materi) }}" method="POST" style="margin-top:10px;display:flex;gap:8px;">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                    <input type="text" name="komentar" class="form-control" style="padding:7px 12px;font-size:12.5px;" placeholder="Balas komentar ini..." required>
                                    <button type="submit" class="btn btn-outline btn-sm">Balas</button>
                                </form>
                            </div>
                        @empty
                            <p style="color:var(--text-muted);margin:0;font-size:13.5px;">Belum ada diskusi pada materi ini. Jadilah yang pertama bertanya!</p>
                        @endforelse
                    @else
                        <p style="color:var(--text-muted);margin:0;font-size:13.5px;">Jalankan <code>php artisan migrate</code> untuk mengaktifkan forum diskusi materi.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Kanan: Catatan Pribadi Siswa + Materi Terkait -->
        <div>
            @if($role === 'siswa' && $progressReady)
                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h3 class="panel-title">Catatan Belajar Pribadi</h3>
                            <p class="panel-subtitle">Hanya Anda yang dapat melihat catatan ini</p>
                        </div>
                    </div>
                    <div class="panel-body">
                        <form action="{{ route('siswa.materi.catatan', $materi) }}" method="POST">
                            @csrf
                            <div class="form-group" style="margin-bottom:12px;">
                                <textarea name="catatan_pribadi" class="form-textarea" rows="5" placeholder="Tulis poin penting, rumus, atau pengingat belajar di sini...">{{ old('catatan_pribadi', $studentProgress?->catatan_pribadi) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">Simpan Catatan</button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3 class="panel-title">Materi Terkait</h3>
                        <p class="panel-subtitle">Rekomendasi di mapel atau kategori serupa</p>
                    </div>
                </div>
                <div class="panel-body">
                    @forelse($relatedMateri as $rel)
                        <a href="{{ route($routePrefix . '.materi.show', $rel) }}" style="display:block;padding:12px;border-radius:12px;border:1px solid var(--border);margin-bottom:10px;background:var(--bg-subtle);transition:border-color .15s;">
                            <div style="font-weight:700;font-size:14px;margin-bottom:4px;">{{ $rel->judul }}</div>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <span class="badge badge-sky">{{ $rel->mataPelajaran->nama_mapel ?? '-' }}</span>
                                <span class="badge badge-slate">{{ $rel->files->count() }} file</span>
                            </div>
                        </a>
                    @empty
                        <p style="color:var(--text-muted);font-size:13.5px;margin:0;">Belum ada materi terkait lainnya.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
