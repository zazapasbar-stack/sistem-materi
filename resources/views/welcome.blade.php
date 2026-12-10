<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'EduMateri Pro') }} - Portal Pembelajaran Digital</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Figtree', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: radial-gradient(circle at 18% 12%, #1e1b4b 0%, #090d1a 48%, #030712 100%);
            color: #f8fafc;
            min-height: 100vh;
            line-height: 1.6;
        }
        a { text-decoration: none; color: inherit; }
        .container { max-width: 1180px; margin: 0 auto; padding: 0 24px; }
        .nav {
            display: flex; align-items: center; justify-content: space-between;
            padding: 22px 0; border-bottom: 1px solid rgba(212, 175, 55, 0.16);
        }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 19px; }
        .brand-mark {
            width: 42px; height: 42px; border-radius: 13px;
            background: linear-gradient(135deg, #d4af37, #f59e0b);
            color: #090d1a; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 10px 24px rgba(212, 175, 55, 0.35);
        }
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 11px 22px; border-radius: 12px; font-weight: 700; font-size: 14px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #f59e0b 100%);
            color: #090d1a; box-shadow: 0 10px 28px rgba(212, 175, 55, 0.35);
        }
        .btn-glass {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #f8fafc;
        }
        .hero {
            padding: 72px 0 54px; text-align: center;
        }
        .pill {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 16px; border-radius: 999px;
            background: rgba(212, 175, 55, 0.14);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: #fde68a; font-size: 12.5px; font-weight: 700; letter-spacing: 0.04em;
            text-transform: uppercase; margin-bottom: 20px;
        }
        .hero h1 {
            font-size: clamp(32px, 5vw, 52px); line-height: 1.15; margin: 0 auto 18px;
            max-width: 820px; font-weight: 800; letter-spacing: -0.03em;
        }
        .hero h1 span {
            background: linear-gradient(135deg, #fde68a, #f59e0b, #38bdf8);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero p {
            color: #cbd5e1; max-width: 660px; margin: 0 auto 30px; font-size: 16.5px;
        }
        .stats {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;
            margin: 46px 0 60px;
        }
        .stat-box {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(212, 175, 55, 0.22);
            border-radius: 18px; padding: 22px; text-align: center;
            backdrop-filter: blur(10px);
        }
        .stat-num { font-size: 32px; font-weight: 800; color: #fde68a; }
        .stat-lbl { font-size: 13px; color: #94a3b8; margin-top: 4px; }
        .features {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding-bottom: 70px;
        }
        .feat-card {
            background: rgba(15, 23, 42, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 20px; padding: 26px;
        }
        .feat-card h3 { margin: 0 0 8px; font-size: 17px; color: #f8fafc; }
        .feat-card p { margin: 0; font-size: 13.5px; color: #94a3b8; }
        .feat-tag {
            display: inline-block; font-size: 11px; font-weight: 700;
            color: #fde68a; background: rgba(212, 175, 55, 0.14);
            padding: 3px 10px; border-radius: 999px; margin-bottom: 12px;
        }
        @media (max-width: 860px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .features { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="nav">
            <div class="brand">
                <div class="brand-mark">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/><path d="M8 7h6"/><path d="M8 11h8"/></svg>
                </div>
                <span>EduMateri <small style="color:#fde68a;font-size:11px;">PRO</small></span>
            </div>

            <div style="display:flex;gap:10px;">
                <a href="{{ route('login') }}" class="btn btn-glass">Masuk</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-gold">Daftar Siswa</a>
                @endif
            </div>
        </nav>

        <section class="hero">
            <div class="pill">Luxury Learning Management Suite</div>
            <h1>Kelola &amp; Pelajari Materi dengan Pengalaman <span>Premium &amp; Interaktif</span></h1>
            <p>Platform terpadu bagi Administrator, Guru, dan Siswa dengan preview dokumen &amp; video langsung, kuis latihan otomatis, forum diskusi tanya jawab, papan pengumuman, serta pelacakan progres belajar.</p>

            <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
                <a href="{{ route('login') }}" class="btn btn-gold">Mulai Sekarang &rarr;</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-glass">Buat Akun Siswa</a>
                @endif
            </div>

            <div class="stats">
                <div class="stat-box">
                    <div class="stat-num">{{ $stats['materi'] }}</div>
                    <div class="stat-lbl">Materi Pembelajaran</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num">{{ $stats['mapel'] }}</div>
                    <div class="stat-lbl">Mata Pelajaran</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num">{{ $stats['guru'] }}</div>
                    <div class="stat-lbl">Tenaga Pengajar</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num">{{ $stats['siswa'] }}</div>
                    <div class="stat-lbl">Siswa Aktif</div>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="feat-card">
                <span class="feat-tag">Multi-File &amp; Preview</span>
                <h3>Baca PDF &amp; Putar Video Langsung</h3>
                <p>Guru dapat mengunggah banyak lampiran sekaligus secara drag-and-drop dan siswa dapat langsung membaca PDF, gambar, audio, maupun video di browser.</p>
            </div>
            <div class="feat-card">
                <span class="feat-tag">Kuis &amp; Evaluasi</span>
                <h3>Latihan Soal &amp; Skor Otomatis</h3>
                <p>Setiap materi dapat dilengkapi kuis pilihan ganda beserta pembahasan. Siswa langsung melihat nilai dan kunci jawaban setelah mengerjakan.</p>
            </div>
            <div class="feat-card">
                <span class="feat-tag">Diskusi &amp; Progres</span>
                <h3>Forum Tanya Jawab &amp; Catatan</h3>
                <p>Siswa dapat berdiskusi langsung dengan guru di halaman materi, menyimpan bookmark, menulis catatan pribadi, dan memantau persentase progres per mapel.</p>
            </div>
        </section>
    </div>
</body>
</html>
