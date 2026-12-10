<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiskusiController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressController;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    try {
        $stats = [
            'materi' => Materi::count(),
            'mapel' => MataPelajaran::count(),
            'guru' => User::where('role', 'guru')->count(),
            'siswa' => User::where('role', 'siswa')->count(),
        ];
    } catch (\Throwable $e) {
        $stats = ['materi' => 0, 'mapel' => 0, 'guru' => 0, 'siswa' => 0];
    }

    return view('welcome', compact('stats'));
})->name('home');

// DASHBOARD REDIRECT BERDASARKAN ROLE
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'guru') {
        return redirect()->route('guru.dashboard');
    }

    if ($role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    }

    abort(403, 'Role tidak dikenali.');
})->middleware('auth')->name('dashboard');

// FILE PREVIEW & DOWNLOAD (TERPROTEKSI AUTH)
Route::middleware('auth')->prefix('files')->name('files.')->group(function () {
    Route::get('/{file}/preview', [FileController::class, 'preview'])->name('preview');
    Route::get('/{file}/download', [FileController::class, 'download'])->name('download');
});

// FITUR BERSAMA: PROFIL, PENGUMUMAN, DISKUSI, & KUIS
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Papan Pengumuman Akademik
    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::patch('/pengumuman/{pengumuman}/pin', [PengumumanController::class, 'togglePin'])->name('pengumuman.pin');
    Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');

    // Forum Diskusi & Tanya Jawab per Materi
    Route::post('/materi/{materi}/diskusi', [DiskusiController::class, 'store'])->name('materi.diskusi.store');
    Route::delete('/diskusi/{diskusi}', [DiskusiController::class, 'destroy'])->name('diskusi.destroy');

    // Kuis Interaktif (Submit oleh Siswa / Pengguna)
    Route::post('/materi/{materi}/kuis/submit', [KuisController::class, 'submit'])->name('materi.kuis.submit');
});

// DASHBOARD & FITUR ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');

        Route::get('users/export', [UserController::class, 'exportCsv'])->name('users.export');
        Route::resource('users', UserController::class);
        Route::resource('mata-pelajaran', MataPelajaranController::class);
        Route::resource('kategori', KategoriController::class);

        Route::post('materi/{materi}/duplicate', [MateriController::class, 'duplicate'])->name('materi.duplicate');
        Route::resource('materi', MateriController::class);
        Route::delete('materi-file/{file}', [MateriController::class, 'destroyFile'])->name('materi.files.destroy');

        Route::get('materi/{materi}/kuis', [KuisController::class, 'manage'])->name('materi.kuis.manage');
        Route::post('materi/{materi}/kuis', [KuisController::class, 'storeSoal'])->name('materi.kuis.store');
        Route::delete('kuis-soal/{soal}', [KuisController::class, 'destroySoal'])->name('kuis.soal.destroy');

        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export', [LaporanController::class, 'exportCsv'])->name('laporan.export');
    });

// DASHBOARD & FITUR GURU
Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'guru'])->name('dashboard');

        Route::post('materi/{materi}/duplicate', [MateriController::class, 'duplicate'])->name('materi.duplicate');
        Route::resource('materi', MateriController::class);
        Route::delete('materi-file/{file}', [MateriController::class, 'destroyFile'])->name('materi.files.destroy');

        Route::get('materi/{materi}/kuis', [KuisController::class, 'manage'])->name('materi.kuis.manage');
        Route::post('materi/{materi}/kuis', [KuisController::class, 'storeSoal'])->name('materi.kuis.store');
        Route::delete('kuis-soal/{soal}', [KuisController::class, 'destroySoal'])->name('kuis.soal.destroy');

        Route::get('referensi', [MateriController::class, 'guruReferensi'])->name('referensi');
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export', [LaporanController::class, 'exportCsv'])->name('laporan.export');
    });

// DASHBOARD & FITUR SISWA
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'siswa'])->name('dashboard');
        Route::get('materi', [MateriController::class, 'siswaIndex'])->name('materi.index');
        Route::get('materi/{materi}', [MateriController::class, 'show'])->name('materi.show');
        Route::get('mata-pelajaran', [MateriController::class, 'siswaMapel'])->name('mapel.index');

        // Progres Belajar, Bookmark & Catatan Pribadi
        Route::get('progres', [ProgressController::class, 'index'])->name('progres.index');
        Route::get('tersimpan', [ProgressController::class, 'bookmarks'])->name('bookmarks.index');
        Route::post('materi/{materi}/complete', [ProgressController::class, 'toggleComplete'])->name('materi.complete');
        Route::post('materi/{materi}/bookmark', [ProgressController::class, 'toggleBookmark'])->name('materi.bookmark');
        Route::post('materi/{materi}/catatan', [ProgressController::class, 'saveNote'])->name('materi.catatan');
    });

require __DIR__.'/auth.php';
