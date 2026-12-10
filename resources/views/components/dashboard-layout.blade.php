@props([
    'title' => 'Dashboard',
    'subtitle' => 'Sistem Informasi Pengelolaan Materi Pembelajaran',
])

@php
    $user = auth()->user();
    $role = $user?->role ?? 'siswa';
    $initials = collect(explode(' ', trim($user?->name ?? 'U')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    $searchRoute = match ($role) {
        'admin' => route('admin.materi.index'),
        'guru' => route('guru.materi.index'),
        default => route('siswa.materi.index'),
    };

    $recentNotices = collect();
    if (\App\Support\FeatureSchema::hasTable('pengumumans')) {
        $recentNotices = \App\Models\Pengumuman::query()
            ->when($role === 'siswa', fn ($q) => $q->whereIn('target_role', ['semua', 'siswa']))
            ->when($role === 'guru', fn ($q) => $q->whereIn('target_role', ['semua', 'guru']))
            ->orderByDesc('is_pinned')
            ->latest()
            ->take(4)
            ->get();
    }
@endphp

<!DOCTYPE html>
<html lang="id" data-theme="light" data-luxury="royal">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - {{ config('app.name', 'EduMateri') }}</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard-theme.css') }}">
    <script>
        (function () {
            try {
                document.documentElement.setAttribute('data-theme', localStorage.getItem('edumateri_theme') || 'light');
                document.documentElement.setAttribute('data-luxury', localStorage.getItem('edumateri_luxury') || 'royal');
            } catch (e) {}
        })();
    </script>
</head>
<body>
<div class="app-shell">
    <div id="sidebar-overlay" class="sidebar-overlay"></div>

    <!-- SIDEBAR -->
    <aside id="app-sidebar" class="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <div class="brand-logo">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                    <path d="M8 7h6"/>
                    <path d="M8 11h8"/>
                </svg>
            </div>
            <div>
                <div class="brand-title">EduMateri <span class="brand-crown">Pro</span></div>
                <div class="brand-sub">Luxury Learning Suite</div>
            </div>
        </a>

        <nav class="sidebar-nav">
            @if($role === 'admin')
                <div class="nav-section-label">Ringkasan</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('pengumuman.index') }}" class="nav-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span>Pengumuman</span>
                </a>

                <div class="nav-section-label">Master Data</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Data Pengguna</span>
                </a>
                <a href="{{ route('admin.mata-pelajaran.index') }}" class="nav-link {{ request()->routeIs('admin.mata-pelajaran.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    <span>Mata Pelajaran</span>
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                    <span>Kategori Materi</span>
                </a>

                <div class="nav-section-label">Akademik &amp; Analitik</div>
                <a href="{{ route('admin.materi.index') }}" class="nav-link {{ request()->routeIs('admin.materi.*') && !request()->routeIs('admin.materi.create') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <span>Kelola Materi &amp; Kuis</span>
                </a>
                <a href="{{ route('admin.materi.create') }}" class="nav-link {{ request()->routeIs('admin.materi.create') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <span>Upload Materi</span>
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    <span>Laporan &amp; Statistik</span>
                </a>
            @elseif($role === 'guru')
                <div class="nav-section-label">Utama</div>
                <a href="{{ route('guru.dashboard') }}" class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                    <span>Dashboard Guru</span>
                </a>
                <a href="{{ route('pengumuman.index') }}" class="nav-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span>Pengumuman</span>
                </a>

                <div class="nav-section-label">Materi &amp; Kuis</div>
                <a href="{{ route('guru.materi.index') }}" class="nav-link {{ request()->routeIs('guru.materi.*') && !request()->routeIs('guru.materi.create') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <span>Materi &amp; Kuis Saya</span>
                </a>
                <a href="{{ route('guru.materi.create') }}" class="nav-link {{ request()->routeIs('guru.materi.create') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <span>Upload Materi</span>
                </a>
                <a href="{{ route('guru.referensi') }}" class="nav-link {{ request()->routeIs('guru.referensi') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    <span>Mapel &amp; Kategori</span>
                </a>
                <a href="{{ route('guru.laporan.index') }}" class="nav-link {{ request()->routeIs('guru.laporan.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    <span>Laporan Materi</span>
                </a>
            @else
                <div class="nav-section-label">Ruang Belajar</div>
                <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                    <span>Beranda Belajar</span>
                </a>
                <a href="{{ route('siswa.materi.index') }}" class="nav-link {{ request()->routeIs('siswa.materi.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                    <span>Katalog Materi</span>
                </a>
                <a href="{{ route('siswa.mapel.index') }}" class="nav-link {{ request()->routeIs('siswa.mapel.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    <span>Mata Pelajaran</span>
                </a>

                <div class="nav-section-label">Aktivitas Saya</div>
                <a href="{{ route('siswa.progres.index') }}" class="nav-link {{ request()->routeIs('siswa.progres.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>Progres &amp; Nilai Kuis</span>
                </a>
                <a href="{{ route('siswa.bookmarks.index') }}" class="nav-link {{ request()->routeIs('siswa.bookmarks.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                    <span>Materi Tersimpan</span>
                </a>
                <a href="{{ route('pengumuman.index') }}" class="nav-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span>Pengumuman</span>
                </a>
            @endif

            <div class="nav-section-label">Akun</div>
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>Profil Saya</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user-card">
                <div class="avatar-circle">{{ $initials }}</div>
                <div style="min-width:0;">
                    <div class="sidebar-user-name">{{ $user?->name }}</div>
                    <div class="sidebar-user-role">{{ $role }}</div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" id="mobile-menu-btn" class="mobile-menu-btn" aria-label="Buka menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>

                <div class="topbar-title-wrap">
                    <h1>{{ $title }}</h1>
                    <p>{{ $subtitle }}</p>
                </div>
            </div>

            <div class="topbar-actions">
                <!-- Command Palette Trigger -->
                <button type="button" id="cmd-open-btn" class="cmd-trigger" title="Cari menu atau materi (Ctrl + K)">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <span class="cmd-text">Navigasi cepat...</span>
                    <span class="kbd-pill">Ctrl K</span>
                </button>

                <!-- Notification Bell Dropdown -->
                <div class="dropdown-box">
                    <button type="button" class="icon-btn" data-dropdown-toggle="notif-dropdown" title="Pengumuman & Notifikasi">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        @if($recentNotices->count())
                            <span class="notif-dot"></span>
                        @endif
                    </button>
                    <div id="notif-dropdown" class="dropdown-menu">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                            <strong style="font-size:13.5px;">Pengumuman Terbaru</strong>
                            <a href="{{ route('pengumuman.index') }}" style="font-size:12px;color:var(--accent);font-weight:600;">Lihat Semua</a>
                        </div>
                        @forelse($recentNotices as $notice)
                            <a href="{{ route('pengumuman.index') }}" style="display:block;padding:9px 10px;border-radius:10px;background:var(--bg-subtle);margin-bottom:6px;">
                                <div style="font-size:12.5px;font-weight:700;">{{ $notice->judul }}</div>
                                <div style="font-size:11.5px;color:var(--text-muted);">{{ $notice->created_at?->diffForHumans() }}</div>
                            </a>
                        @empty
                            <div style="font-size:12.5px;color:var(--text-muted);padding:10px 0;">Belum ada pengumuman terbaru.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Luxury Palette Picker -->
                <div class="dropdown-box">
                    <button type="button" class="icon-btn" data-dropdown-toggle="palette-dropdown" title="Pilih Tema Mewah">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r=".5"/><circle cx="17.5" cy="10.5" r=".5"/><circle cx="8.5" cy="7.5" r=".5"/><circle cx="6.5" cy="12.5" r=".5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>
                    </button>
                    <div id="palette-dropdown" class="dropdown-menu" style="width:270px;">
                        <strong style="font-size:13px;">Tema Warna Mewah</strong>
                        <p style="margin:2px 0 8px;font-size:11.5px;color:var(--text-muted);">Pilih nuansa warna favorit Anda</p>
                        <div class="palette-swatches">
                            <button type="button" class="swatch-btn" data-luxury-choice="royal">
                                <span class="swatch-dot" style="background:linear-gradient(135deg,#1e1b4b,#d4af37);"></span>
                                <span>Royal Gold</span>
                            </button>
                            <button type="button" class="swatch-btn" data-luxury-choice="emerald">
                                <span class="swatch-dot" style="background:linear-gradient(135deg,#064e3b,#d4af37);"></span>
                                <span>Emerald</span>
                            </button>
                            <button type="button" class="swatch-btn" data-luxury-choice="amethyst">
                                <span class="swatch-dot" style="background:linear-gradient(135deg,#3b0764,#f472b6);"></span>
                                <span>Amethyst</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Light/Dark Toggle -->
                <button type="button" id="theme-toggle-btn" class="icon-btn" title="Ganti Mode Terang / Gelap">
                    <svg id="theme-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg id="theme-icon-sun" style="display:none;" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>

                <a href="{{ route('profile.edit') }}" class="user-pill" title="Pengaturan Profil">
                    <span class="avatar-circle" style="width:29px;height:29px;font-size:12px;">{{ $initials }}</span>
                    <span>{{ Str::words($user?->name ?? 'User', 2, '') }}</span>
                </a>
            </div>
        </header>

        <main class="page-content">
            @if(session('success'))
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;cursor:pointer;font-weight:bold;">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;cursor:pointer;font-weight:bold;">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <div>
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="margin:6px 0 0 18px;padding:0;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

<!-- COMMAND PALETTE MODAL (Ctrl + K) -->
<div id="cmd-palette-modal" class="cmd-backdrop">
    <div class="cmd-box">
        <div class="cmd-input-wrap">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="cmd-search-input" placeholder="Ketik nama menu atau tekan Enter untuk mencari materi...">
            <span class="kbd-pill">ESC</span>
        </div>
        <div class="cmd-list">
            <form action="{{ $searchRoute }}" method="GET" style="padding:0 4px 8px;">
                <div style="display:flex;gap:8px;">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul materi langsung..." style="padding:8px 12px;font-size:13px;">
                    <button type="submit" class="btn btn-primary btn-sm">Cari Materi</button>
                </div>
            </form>

            <a href="{{ route('dashboard') }}" class="cmd-item" data-cmd-item><span>Dashboard Utama</span><span class="badge badge-slate">Menu</span></a>
            <a href="{{ route('pengumuman.index') }}" class="cmd-item" data-cmd-item><span>Papan Pengumuman</span><span class="badge badge-gold">Info</span></a>

            @if($role === 'admin')
                <a href="{{ route('admin.users.index') }}" class="cmd-item" data-cmd-item><span>Kelola Data Pengguna</span><span class="badge badge-indigo">Admin</span></a>
                <a href="{{ route('admin.mata-pelajaran.index') }}" class="cmd-item" data-cmd-item><span>Kelola Mata Pelajaran</span><span class="badge badge-indigo">Admin</span></a>
                <a href="{{ route('admin.kategori.index') }}" class="cmd-item" data-cmd-item><span>Kelola Kategori Materi</span><span class="badge badge-indigo">Admin</span></a>
                <a href="{{ route('admin.materi.create') }}" class="cmd-item" data-cmd-item><span>Upload Materi Baru</span><span class="badge badge-emerald">Aksi</span></a>
                <a href="{{ route('admin.laporan.index') }}" class="cmd-item" data-cmd-item><span>Laporan &amp; Statistik CSV</span><span class="badge badge-sky">Laporan</span></a>
            @elseif($role === 'guru')
                <a href="{{ route('guru.materi.index') }}" class="cmd-item" data-cmd-item><span>Materi &amp; Kuis Saya</span><span class="badge badge-indigo">Guru</span></a>
                <a href="{{ route('guru.materi.create') }}" class="cmd-item" data-cmd-item><span>Upload Materi Baru</span><span class="badge badge-emerald">Aksi</span></a>
                <a href="{{ route('guru.referensi') }}" class="cmd-item" data-cmd-item><span>Daftar Mapel &amp; Kategori</span><span class="badge badge-sky">Referensi</span></a>
                <a href="{{ route('guru.laporan.index') }}" class="cmd-item" data-cmd-item><span>Laporan Materi Saya</span><span class="badge badge-sky">Laporan</span></a>
            @else
                <a href="{{ route('siswa.materi.index') }}" class="cmd-item" data-cmd-item><span>Katalog Materi Pembelajaran</span><span class="badge badge-indigo">Belajar</span></a>
                <a href="{{ route('siswa.mapel.index') }}" class="cmd-item" data-cmd-item><span>Daftar Mata Pelajaran</span><span class="badge badge-sky">Mapel</span></a>
                <a href="{{ route('siswa.progres.index') }}" class="cmd-item" data-cmd-item><span>Progres Belajar &amp; Nilai Kuis</span><span class="badge badge-emerald">Progres</span></a>
                <a href="{{ route('siswa.bookmarks.index') }}" class="cmd-item" data-cmd-item><span>Materi Tersimpan (Bookmark)</span><span class="badge badge-amber">Simpan</span></a>
            @endif
            <a href="{{ route('profile.edit') }}" class="cmd-item" data-cmd-item><span>Pengaturan Profil &amp; Password</span><span class="badge badge-slate">Akun</span></a>
        </div>
    </div>
</div>

<script src="{{ asset('js/dashboard-theme.js') }}"></script>
</body>
</html>
