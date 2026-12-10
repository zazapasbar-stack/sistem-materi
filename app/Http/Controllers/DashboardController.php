<?php

namespace App\Http\Controllers;

use App\Models\FileMateri;
use App\Models\Kategori;
use App\Models\KuisHasil;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\MateriDiskusi;
use App\Models\MateriLog;
use App\Models\MateriProgress;
use App\Models\Pengumuman;
use App\Models\User;
use App\Support\FeatureSchema;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin dashboard with live analytics, popular materials, and announcements.
     */
    public function admin(): View
    {
        $totalUsers = User::count();
        $totalMapel = MataPelajaran::count();
        $totalKategori = Kategori::count();
        $totalMateri = Materi::count();
        $totalFiles = FileMateri::count();

        $roleCounts = [
            'admin' => User::where('role', 'admin')->count(),
            'guru' => User::where('role', 'guru')->count(),
            'siswa' => User::where('role', 'siswa')->count(),
        ];

        $mapelDistribution = MataPelajaran::withCount('materi')
            ->orderByDesc('materi_count')
            ->take(6)
            ->get();

        $kategoriDistribution = Kategori::withCount('materi')
            ->orderByDesc('materi_count')
            ->take(6)
            ->get();

        $weeklyUploads = $this->buildWeeklyUploadSeries();

        $recentMateri = Materi::with(['user', 'mataPelajaran', 'kategori', 'files'])
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        $totalInteraksi = FeatureSchema::hasTable('materi_logs') ? MateriLog::count() : 0;
        $totalDiskusi = FeatureSchema::hasTable('materi_diskusis') ? MateriDiskusi::count() : 0;

        $popularMateri = FeatureSchema::hasTable('materi_logs')
            ? Materi::with(['mataPelajaran', 'user'])
                ->withCount('logs')
                ->orderByDesc('logs_count')
                ->take(5)
                ->get()
            : collect();

        $pinnedPengumuman = FeatureSchema::hasTable('pengumumans')
            ? Pengumuman::with('user')->orderByDesc('is_pinned')->latest()->take(2)->get()
            : collect();

        $extendedReady = FeatureSchema::allExtendedReady();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalMapel',
            'totalKategori',
            'totalMateri',
            'totalFiles',
            'roleCounts',
            'mapelDistribution',
            'kategoriDistribution',
            'weeklyUploads',
            'recentMateri',
            'recentUsers',
            'totalInteraksi',
            'totalDiskusi',
            'popularMateri',
            'pinnedPengumuman',
            'extendedReady'
        ));
    }

    /**
     * Display the Guru dashboard with personal teaching statistics and student engagement.
     */
    public function guru(): View
    {
        $userId = auth()->id();

        $totalMateriSaya = Materi::where('user_id', $userId)->count();
        $totalFileSaya = FileMateri::whereHas('materi', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count();
        $totalMapel = MataPelajaran::count();
        $totalKategori = Kategori::count();

        $totalViewsSaya = FeatureSchema::hasTable('materi_logs')
            ? MateriLog::whereHas('materi', fn ($q) => $q->where('user_id', $userId))->count()
            : 0;

        $totalDiskusiSaya = FeatureSchema::hasTable('materi_diskusis')
            ? MateriDiskusi::whereHas('materi', fn ($q) => $q->where('user_id', $userId))->count()
            : 0;

        $mapelSaya = MataPelajaran::withCount(['materi' => function ($query) use ($userId) {
            $query->where('user_id', $userId);
        }])
            ->orderByDesc('materi_count')
            ->take(6)
            ->get();

        $weeklyUploads = $this->buildWeeklyUploadSeries($userId);

        $recentMateri = Materi::with(['mataPelajaran', 'kategori', 'files'])
            ->where('user_id', $userId)
            ->latest()
            ->take(6)
            ->get();

        $pinnedPengumuman = FeatureSchema::hasTable('pengumumans')
            ? Pengumuman::with('user')
                ->whereIn('target_role', ['semua', 'guru'])
                ->orderByDesc('is_pinned')
                ->latest()
                ->take(2)
                ->get()
            : collect();

        return view('guru.dashboard', compact(
            'totalMateriSaya',
            'totalFileSaya',
            'totalMapel',
            'totalKategori',
            'totalViewsSaya',
            'totalDiskusiSaya',
            'mapelSaya',
            'weeklyUploads',
            'recentMateri',
            'pinnedPengumuman'
        ));
    }

    /**
     * Display the Siswa learning hub dashboard.
     */
    public function siswa(): View
    {
        $userId = auth()->id();
        $totalMateri = Materi::count();
        $totalMapel = MataPelajaran::count();
        $totalKategori = Kategori::count();
        $totalFiles = FileMateri::count();

        $progressReady = FeatureSchema::hasTable('materi_progress');
        $doneCount = $progressReady
            ? MateriProgress::where('user_id', $userId)->where('is_completed', true)->count()
            : 0;
        $bookmarkCount = $progressReady
            ? MateriProgress::where('user_id', $userId)->where('is_bookmarked', true)->count()
            : 0;
        $progressMap = $progressReady
            ? MateriProgress::where('user_id', $userId)->get()->keyBy('materi_id')
            : collect();

        $avgQuizScore = FeatureSchema::hasTable('kuis_hasils')
            ? KuisHasil::where('user_id', $userId)->avg('skor')
            : null;

        $mapelList = MataPelajaran::withCount('materi')
            ->orderByDesc('materi_count')
            ->take(8)
            ->get();

        $latestMateri = Materi::with(['user', 'mataPelajaran', 'kategori', 'files'])
            ->latest()
            ->take(9)
            ->get();

        $pinnedPengumuman = FeatureSchema::hasTable('pengumumans')
            ? Pengumuman::with('user')
                ->whereIn('target_role', ['semua', 'siswa'])
                ->orderByDesc('is_pinned')
                ->latest()
                ->take(2)
                ->get()
            : collect();

        return view('siswa.dashboard', compact(
            'totalMateri',
            'totalMapel',
            'totalKategori',
            'totalFiles',
            'progressReady',
            'doneCount',
            'bookmarkCount',
            'progressMap',
            'avgQuizScore',
            'mapelList',
            'latestMateri',
            'pinnedPengumuman'
        ));
    }

    /**
     * Build a 7-day upload count series for lightweight dashboard charts.
     */
    private function buildWeeklyUploadSeries(?int $userId = null): array
    {
        $startDate = Carbon::today()->subDays(6);

        $rawCounts = Materi::query()
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->where('created_at', '>=', $startDate)
            ->select(DB::raw('DATE(created_at) as tanggal'), DB::raw('COUNT(*) as total'))
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $series = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $key = $date->format('Y-m-d');
            $series[] = [
                'label' => $date->translatedFormat('D'),
                'date' => $date->format('d M'),
                'count' => (int) ($rawCounts[$key] ?? 0),
            ];
        }

        return $series;
    }
}
