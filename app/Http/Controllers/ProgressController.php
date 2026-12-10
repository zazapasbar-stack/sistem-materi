<?php

namespace App\Http\Controllers;

use App\Models\KuisHasil;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\MateriProgress;
use App\Support\FeatureSchema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgressController extends Controller
{
    /**
     * Toggle completed state for a learning material.
     */
    public function toggleComplete(Materi $materi): RedirectResponse
    {
        if (! FeatureSchema::hasTable('materi_progress')) {
            return back()->with('error', 'Tabel progres belum dimigrasi.');
        }

        $progress = MateriProgress::firstOrNew([
            'user_id' => auth()->id(),
            'materi_id' => $materi->id,
        ]);

        $progress->is_completed = ! $progress->is_completed;
        $progress->last_viewed_at = now();
        $progress->save();

        return back()->with('success', $progress->is_completed
            ? 'Materi ditandai selesai dipelajari!'
            : 'Status selesai materi dibatalkan.');
    }

    /**
     * Toggle bookmark state for a learning material.
     */
    public function toggleBookmark(Materi $materi): RedirectResponse
    {
        if (! FeatureSchema::hasTable('materi_progress')) {
            return back()->with('error', 'Tabel progres belum dimigrasi.');
        }

        $progress = MateriProgress::firstOrNew([
            'user_id' => auth()->id(),
            'materi_id' => $materi->id,
        ]);

        $progress->is_bookmarked = ! $progress->is_bookmarked;
        $progress->last_viewed_at = now();
        $progress->save();

        return back()->with('success', $progress->is_bookmarked
            ? 'Materi disimpan ke daftar Bookmark Anda.'
            : 'Materi dihapus dari Bookmark.');
    }

    /**
     * Save personal study notes for a material.
     */
    public function saveNote(Request $request, Materi $materi): RedirectResponse
    {
        if (! FeatureSchema::hasTable('materi_progress')) {
            return back()->with('error', 'Tabel progres belum dimigrasi.');
        }

        $request->validate([
            'catatan_pribadi' => 'nullable|string|max:5000',
        ]);

        $progress = MateriProgress::firstOrNew([
            'user_id' => auth()->id(),
            'materi_id' => $materi->id,
        ]);

        $progress->catatan_pribadi = $request->catatan_pribadi;
        $progress->last_viewed_at = now();
        $progress->save();

        return back()->with('success', 'Catatan belajar pribadi berhasil disimpan.');
    }

    /**
     * Display student's bookmarked materials.
     */
    public function bookmarks(): View
    {
        $ready = FeatureSchema::hasTable('materi_progress');
        $bookmarks = collect();

        if ($ready) {
            $bookmarks = MateriProgress::with(['materi.mataPelajaran', 'materi.kategori', 'materi.user', 'materi.files'])
                ->where('user_id', auth()->id())
                ->where('is_bookmarked', true)
                ->latest('updated_at')
                ->get()
                ->filter(fn ($p) => $p->materi !== null);
        }

        return view('siswa.bookmarks', compact('bookmarks', 'ready'));
    }

    /**
     * Display overall student learning progress, subject breakdown, notes, and quiz scores.
     */
    public function index(): View
    {
        $userId = auth()->id();
        $ready = FeatureSchema::hasTable('materi_progress');
        $quizReady = FeatureSchema::hasTable('kuis_hasils');

        $totalMateri = Materi::count();
        $completedIds = $ready
            ? MateriProgress::where('user_id', $userId)->where('is_completed', true)->pluck('materi_id')->all()
            : [];
        $bookmarkedCount = $ready
            ? MateriProgress::where('user_id', $userId)->where('is_bookmarked', true)->count()
            : 0;
        $notesList = $ready
            ? MateriProgress::with('materi.mataPelajaran')
                ->where('user_id', $userId)
                ->whereNotNull('catatan_pribadi')
                ->where('catatan_pribadi', '!=', '')
                ->latest('updated_at')
                ->get()
            : collect();

        $mapelProgress = MataPelajaran::with(['materi:id,mapel_id'])
            ->orderBy('nama_mapel')
            ->get()
            ->map(function ($mapel) use ($completedIds) {
                $total = $mapel->materi->count();
                $done = $mapel->materi->whereIn('id', $completedIds)->count();
                $pct = $total > 0 ? round(($done / $total) * 100) : 0;

                return [
                    'id' => $mapel->id,
                    'nama_mapel' => $mapel->nama_mapel,
                    'total' => $total,
                    'done' => $done,
                    'percent' => $pct,
                ];
            });

        $completedCount = count($completedIds);
        $overallPercent = $totalMateri > 0 ? round(($completedCount / $totalMateri) * 100) : 0;

        $quizResults = $quizReady
            ? KuisHasil::with('materi.mataPelajaran')
                ->where('user_id', $userId)
                ->latest()
                ->take(10)
                ->get()
            : collect();

        $avgScore = $quizResults->count() ? round($quizResults->avg('skor'), 1) : null;

        return view('siswa.progres', compact(
            'ready',
            'totalMateri',
            'completedCount',
            'bookmarkedCount',
            'overallPercent',
            'mapelProgress',
            'notesList',
            'quizResults',
            'avgScore'
        ));
    }
}
