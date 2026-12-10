<?php

namespace App\Http\Controllers;

use App\Models\FileMateri;
use App\Models\Kategori;
use App\Models\MataPelajaran;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    /**
     * Display analytics and material reports for Admin or Guru.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';

        $materiQuery = Materi::with(['user', 'mataPelajaran', 'kategori', 'files'])
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('mapel_id'), fn ($q) => $q->where('mapel_id', $request->mapel_id))
            ->when($request->filled('kategori_id'), fn ($q) => $q->where('kategori_id', $request->kategori_id));

        $materiList = $materiQuery->latest()->get();

        $summary = [
            'total_materi' => $materiList->count(),
            'total_files' => $materiList->sum(fn ($m) => $m->files->count()),
            'total_mapel' => MataPelajaran::count(),
            'total_kategori' => Kategori::count(),
            'total_guru' => $isAdmin ? User::where('role', 'guru')->count() : 1,
            'total_siswa' => $isAdmin ? User::where('role', 'siswa')->count() : null,
        ];

        $perMapel = MataPelajaran::withCount(['materi' => function ($q) use ($isAdmin, $user) {
            if (! $isAdmin) {
                $q->where('user_id', $user->id);
            }
        }])->orderByDesc('materi_count')->get();

        $perKategori = Kategori::withCount(['materi' => function ($q) use ($isAdmin, $user) {
            if (! $isAdmin) {
                $q->where('user_id', $user->id);
            }
        }])->orderByDesc('materi_count')->get();

        $topGuru = $isAdmin
            ? User::where('role', 'guru')->withCount('materi')->orderByDesc('materi_count')->take(5)->get()
            : collect();

        $fileBreakdown = FileMateri::query()
            ->when(! $isAdmin, function ($q) use ($user) {
                $q->whereHas('materi', fn ($m) => $m->where('user_id', $user->id));
            })
            ->get()
            ->groupBy('file_category')
            ->map->count();

        return view('laporan.index', compact(
            'isAdmin',
            'materiList',
            'summary',
            'perMapel',
            'perKategori',
            'topGuru',
            'fileBreakdown'
        ));
    }

    /**
     * Export material report as a UTF-8 CSV spreadsheet.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';

        $materiList = Materi::with(['user', 'mataPelajaran', 'kategori', 'files'])
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('mapel_id'), fn ($q) => $q->where('mapel_id', $request->mapel_id))
            ->when($request->filled('kategori_id'), fn ($q) => $q->where('kategori_id', $request->kategori_id))
            ->latest()
            ->get();

        $filename = 'laporan-materi-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($materiList) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean opening in Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Judul Materi',
                'Mata Pelajaran',
                'Kategori',
                'Pengunggah',
                'Jumlah Lampiran',
                'Tanggal Dibuat',
            ]);

            foreach ($materiList as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item->judul,
                    $item->mataPelajaran->nama_mapel ?? '-',
                    $item->kategori->nama_kategori ?? '-',
                    $item->user->name ?? '-',
                    $item->files->count(),
                    $item->created_at?->format('d/m/Y H:i') ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
