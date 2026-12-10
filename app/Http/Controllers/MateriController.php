<?php

namespace App\Http\Controllers;

use App\Models\FileMateri;
use App\Models\Kategori;
use App\Models\KuisHasil;
use App\Models\KuisSoal;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\MateriDiskusi;
use App\Models\MateriLog;
use App\Models\MateriProgress;
use App\Support\FeatureSchema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MateriController extends Controller
{
    /**
     * Allowed upload extensions for learning materials.
     */
    private const ALLOWED_MIMES = 'pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,gif,webp,mp4,webm,mp3,wav,zip,rar';

    /**
     * List materials for Admin or Guru with search and filter support.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $scope = $request->get('scope', $isAdmin ? 'semua' : 'saya');

        $query = Materi::with(['user', 'mataPelajaran', 'kategori', 'files'])
            ->when(! $isAdmin && $scope !== 'semua', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('mapel_id'), function ($query) use ($request) {
                $query->where('mapel_id', $request->mapel_id);
            })
            ->when($request->filled('kategori_id'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori_id);
            });

        if (FeatureSchema::hasTable('kuis_soals')) {
            $query->withCount('kuisSoals');
        }
        if (FeatureSchema::hasTable('materi_diskusis')) {
            $query->withCount('diskusi');
        }
        if (FeatureSchema::hasTable('materi_logs')) {
            $query->withCount(['logs as views_count' => fn ($q) => $q->where('action', 'view')]);
        }

        $materi = $query->latest()->paginate(9)->withQueryString();

        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('materi.index', compact(
            'materi',
            'mapelList',
            'kategoriList',
            'isAdmin',
            'scope'
        ));
    }

    /**
     * Show the create material form.
     */
    public function create(): View
    {
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $isAdmin = auth()->user()->role === 'admin';

        return view('materi.create', compact('mapelList', 'kategoriList', 'isAdmin'));
    }

    /**
     * Store a newly created material and its uploaded files.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'mapel_id' => 'required|exists:mata_pelajaran,id',
            'kategori_id' => 'required|exists:kategori,id',
            'deskripsi' => 'nullable|string',
            'files.*' => 'nullable|file|max:25600|mimes:' . self::ALLOWED_MIMES,
        ], [
            'files.*.max' => 'Ukuran setiap file maksimal 25 MB.',
            'files.*.mimes' => 'Format file tidak didukung.',
        ]);

        $materi = Materi::create([
            'user_id' => auth()->id(),
            'mapel_id' => $request->mapel_id,
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        $this->storeUploadedFiles($request, $materi);

        $routePrefix = auth()->user()->role === 'admin' ? 'admin' : 'guru';

        return redirect()
            ->route($routePrefix . '.materi.index')
            ->with('success', 'Materi pembelajaran berhasil diunggah.');
    }

    /**
     * Display a specific material with inline previews, discussion, quiz, and personal notes.
     */
    public function show(Materi $materi): View
    {
        $materi->load(['user', 'mataPelajaran', 'kategori', 'files']);
        $user = auth()->user();

        if (FeatureSchema::hasTable('materi_logs')) {
            MateriLog::create([
                'materi_id' => $materi->id,
                'user_id' => $user->id,
                'action' => 'view',
            ]);
        }

        $viewCount = FeatureSchema::hasTable('materi_logs')
            ? MateriLog::where('materi_id', $materi->id)->where('action', 'view')->count()
            : 0;
        $downloadCount = FeatureSchema::hasTable('materi_logs')
            ? MateriLog::where('materi_id', $materi->id)->where('action', 'download')->count()
            : 0;

        $diskusiReady = FeatureSchema::hasTable('materi_diskusis');
        $diskusiList = $diskusiReady
            ? MateriDiskusi::with(['user', 'replies'])
                ->where('materi_id', $materi->id)
                ->whereNull('parent_id')
                ->latest()
                ->get()
            : collect();

        $progressReady = FeatureSchema::hasTable('materi_progress');
        $studentProgress = null;
        if ($progressReady && $user->role === 'siswa') {
            $studentProgress = MateriProgress::firstOrCreate(
                ['user_id' => $user->id, 'materi_id' => $materi->id],
                ['last_viewed_at' => now()]
            );
            $studentProgress->update(['last_viewed_at' => now()]);
        }

        $kuisReady = FeatureSchema::hasTable('kuis_soals') && FeatureSchema::hasTable('kuis_hasils');
        $kuisSoals = $kuisReady ? $materi->kuisSoals()->get() : collect();
        $latestKuisHasil = $kuisReady
            ? KuisHasil::where('materi_id', $materi->id)->where('user_id', $user->id)->latest()->first()
            : null;

        $relatedMateri = Materi::with(['mataPelajaran', 'kategori', 'files'])
            ->where('id', '!=', $materi->id)
            ->where(function ($query) use ($materi) {
                $query->where('mapel_id', $materi->mapel_id)
                    ->orWhere('kategori_id', $materi->kategori_id);
            })
            ->latest()
            ->take(4)
            ->get();

        return view('materi.show', compact(
            'materi',
            'relatedMateri',
            'viewCount',
            'downloadCount',
            'diskusiReady',
            'diskusiList',
            'progressReady',
            'studentProgress',
            'kuisReady',
            'kuisSoals',
            'latestKuisHasil'
        ));
    }

    /**
     * Show the edit material form.
     */
    public function edit(Materi $materi): View
    {
        $this->authorizeOwnerOrAdmin($materi);

        $materi->load('files');
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();
        $isAdmin = auth()->user()->role === 'admin';

        return view('materi.edit', compact('materi', 'mapelList', 'kategoriList', 'isAdmin'));
    }

    /**
     * Update material metadata and optionally append new files.
     */
    public function update(Request $request, Materi $materi): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($materi);

        $request->validate([
            'judul' => 'required|string|max:255',
            'mapel_id' => 'required|exists:mata_pelajaran,id',
            'kategori_id' => 'required|exists:kategori,id',
            'deskripsi' => 'nullable|string',
            'files.*' => 'nullable|file|max:25600|mimes:' . self::ALLOWED_MIMES,
        ], [
            'files.*.max' => 'Ukuran setiap file maksimal 25 MB.',
            'files.*.mimes' => 'Format file tidak didukung.',
        ]);

        $materi->update([
            'mapel_id' => $request->mapel_id,
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        $this->storeUploadedFiles($request, $materi);

        $routePrefix = auth()->user()->role === 'admin' ? 'admin' : 'guru';

        return redirect()
            ->route($routePrefix . '.materi.index')
            ->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    /**
     * Duplicate a material (and its quiz questions if available) for quick reuse.
     */
    public function duplicate(Materi $materi): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($materi);

        $copy = Materi::create([
            'user_id' => auth()->id(),
            'mapel_id' => $materi->mapel_id,
            'kategori_id' => $materi->kategori_id,
            'judul' => $materi->judul . ' (Salinan)',
            'deskripsi' => $materi->deskripsi,
        ]);

        if (FeatureSchema::hasTable('kuis_soals')) {
            foreach ($materi->kuisSoals as $soal) {
                KuisSoal::create([
                    'materi_id' => $copy->id,
                    'pertanyaan' => $soal->pertanyaan,
                    'opsi_a' => $soal->opsi_a,
                    'opsi_b' => $soal->opsi_b,
                    'opsi_c' => $soal->opsi_c,
                    'opsi_d' => $soal->opsi_d,
                    'jawaban_benar' => $soal->jawaban_benar,
                    'pembahasan' => $soal->pembahasan,
                ]);
            }
        }

        $routePrefix = auth()->user()->role === 'admin' ? 'admin' : 'guru';

        return redirect()
            ->route($routePrefix . '.materi.edit', $copy)
            ->with('success', 'Materi berhasil diduplikasi. Anda dapat mengedit dan mengunggah file baru.');
    }

    /**
     * Delete a material and all associated files from disk.
     */
    public function destroy(Materi $materi): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($materi);

        foreach ($materi->files as $file) {
            if ($file->path_file && Storage::disk('public')->exists($file->path_file)) {
                Storage::disk('public')->delete($file->path_file);
            }
        }

        $materi->delete();

        $routePrefix = auth()->user()->role === 'admin' ? 'admin' : 'guru';

        return redirect()
            ->route($routePrefix . '.materi.index')
            ->with('success', 'Materi pembelajaran berhasil dihapus.');
    }

    /**
     * Remove a single attached file from a material.
     */
    public function destroyFile(FileMateri $file): RedirectResponse
    {
        $materi = $file->materi;
        if (! $materi) {
            abort(404);
        }

        $this->authorizeOwnerOrAdmin($materi);

        if ($file->path_file && Storage::disk('public')->exists($file->path_file)) {
            Storage::disk('public')->delete($file->path_file);
        }

        $file->delete();

        return back()->with('success', 'Lampiran file berhasil dihapus.');
    }

    /**
     * Student catalog view of all published learning materials.
     */
    public function siswaIndex(Request $request): View
    {
        $query = Materi::with(['user', 'mataPelajaran', 'kategori', 'files'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('mapel_id'), function ($query) use ($request) {
                $query->where('mapel_id', $request->mapel_id);
            })
            ->when($request->filled('kategori_id'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori_id);
            });

        if (FeatureSchema::hasTable('kuis_soals')) {
            $query->withCount('kuisSoals');
        }

        $sort = $request->get('sort', 'terbaru');
        if ($sort === 'terpopuler' && FeatureSchema::hasTable('materi_logs')) {
            $query->withCount('logs')->orderByDesc('logs_count');
        } else {
            $query->latest();
        }

        $materi = $query->paginate(12)->withQueryString();

        $progressMap = FeatureSchema::hasTable('materi_progress')
            ? MateriProgress::where('user_id', auth()->id())->get()->keyBy('materi_id')
            : collect();

        $mapelList = MataPelajaran::withCount('materi')->orderBy('nama_mapel')->get();
        $kategoriList = Kategori::withCount('materi')->orderBy('nama_kategori')->get();

        return view('siswa.materi.index', compact('materi', 'mapelList', 'kategoriList', 'progressMap', 'sort'));
    }

    /**
     * Student directory grouped by Mata Pelajaran.
     */
    public function siswaMapel(): View
    {
        $mapelList = MataPelajaran::withCount('materi')
            ->with(['materi' => function ($query) {
                $query->latest()->take(3);
            }])
            ->orderBy('nama_mapel')
            ->get();

        return view('siswa.mapel.index', compact('mapelList'));
    }

    /**
     * Guru read-only directory of Mata Pelajaran and Kategori.
     */
    public function guruReferensi(): View
    {
        $mapelList = MataPelajaran::withCount('materi')->orderBy('nama_mapel')->get();
        $kategoriList = Kategori::withCount('materi')->orderBy('nama_kategori')->get();

        return view('guru.referensi', compact('mapelList', 'kategoriList'));
    }

    private function storeUploadedFiles(Request $request, Materi $materi): void
    {
        if (! $request->hasFile('files')) {
            return;
        }

        foreach ($request->file('files') as $uploadedFile) {
            if (! $uploadedFile || ! $uploadedFile->isValid()) {
                continue;
            }

            $path = $uploadedFile->store('materi/' . $materi->id, 'public');
            $ext = strtolower($uploadedFile->getClientOriginalExtension() ?: 'file');

            FileMateri::create([
                'materi_id' => $materi->id,
                'nama_file' => $uploadedFile->getClientOriginalName(),
                'path_file' => $path,
                'tipe_file' => $ext,
            ]);
        }
    }

    private function authorizeOwnerOrAdmin(Materi $materi): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'guru' && (int) $materi->user_id === (int) $user->id) {
            return;
        }

        abort(403, 'Anda tidak memiliki izin untuk mengubah materi ini.');
    }
}
