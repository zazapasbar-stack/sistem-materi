<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'EduMateri - Sistem Materi') }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Figtree', 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: radial-gradient(circle at 15% 20%, #312e81 0%, #0f172a 55%, #020617 100%);
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth-shell {
            width: 100%;
            max-width: 960px;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(2, 6, 23, 0.55);
        }
        .auth-showcase {
            background: linear-gradient(155deg, #070b16 0%, #1e1b4b 52%, #312e81 100%);
            color: #ffffff;
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            border-right: 1px solid rgba(212, 175, 55, 0.25);
        }
        .auth-showcase::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.22) 0%, transparent 70%);
            right: -80px;
            bottom: -80px;
        }
        .auth-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .auth-brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-showcase h1 {
            font-size: 28px;
            line-height: 1.25;
            margin: 28px 0 12px;
            font-weight: 800;
        }
        .auth-showcase p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 14.5px;
            line-height: 1.6;
            margin: 0;
        }
        .auth-feature-list {
            list-style: none;
            padding: 0;
            margin: 28px 0 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
            font-size: 13.5px;
        }
        .auth-feature-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.12);
            padding: 10px 14px;
            border-radius: 12px;
        }
        .auth-form-pane {
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .auth-form-title {
            margin: 0 0 6px;
            font-size: 23px;
            font-weight: 800;
            color: #0f172a;
        }
        .auth-form-sub {
            margin: 0 0 24px;
            font-size: 14px;
            color: #64748b;
        }
        .auth-group {
            margin-bottom: 16px;
        }
        .auth-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .auth-input {
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .auth-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        }
        .auth-error {
            color: #e11d48;
            font-size: 12.5px;
            margin-top: 5px;
        }
        .auth-btn {
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.25);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .auth-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(79, 70, 229, 0.32);
        }
        .auth-links {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 14px 0 20px;
            font-size: 13px;
            color: #475569;
        }
        .auth-links a {
            color: #4f46e5;
            font-weight: 600;
            text-decoration: none;
        }
        .auth-links a:hover { text-decoration: underline; }
        @media (max-width: 820px) {
            .auth-shell { grid-template-columns: 1fr; max-width: 460px; }
            .auth-showcase { display: none; }
            .auth-form-pane { padding: 32px 26px; }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="auth-showcase">
            <div>
                <div class="auth-brand">
                    <div class="auth-brand-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/><path d="M8 7h6"/><path d="M8 11h8"/></svg>
                    </div>
                    <div>
                        <div style="font-weight:800;font-size:18px;">EduMateri</div>
                        <div style="font-size:12px;opacity:0.8;">Sistem Pengelolaan Materi</div>
                    </div>
                </div>

                <h1>Platform Materi Belajar Modern & Terstruktur</h1>
                <p>Kelola bahan ajar, unggah multi-lampiran PDF hingga video, dan pelajari materi secara interaktif untuk Admin, Guru, dan Siswa.</p>

                <ul class="auth-feature-list">
                    <li><span>&#10003;</span> Upload multi-file PDF, Dokumen, Gambar & Video</li>
                    <li><span>&#10003;</span> Preview materi langsung di browser & unduh cepat</li>
                    <li><span>&#10003;</span> Dashboard statistik, laporan CSV & mode gelap</li>
                </ul>
            </div>

            <div style="font-size:12px;opacity:0.78;position:relative;z-index:2;">
                &copy; {{ date('Y') }} {{ config('app.name', 'Sistem Materi') }}
            </div>
        </div>

        <div class="auth-form-pane">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
