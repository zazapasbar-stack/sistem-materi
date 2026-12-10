<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Support\FeatureSchema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    /**
     * Display announcements board based on user role.
     */
    public function index(): View
    {
        $user = auth()->user();
        $role = $user->role;
        $canManage = in_array($role, ['admin', 'guru']);
        $ready = FeatureSchema::hasTable('pengumumans');

        $pengumumans = collect();
        if ($ready) {
            $pengumumans = Pengumuman::with('user')
                ->when($role === 'siswa', function ($q) {
                    $q->whereIn('target_role', ['semua', 'siswa']);
                })
                ->when($role === 'guru', function ($q) use ($user) {
                    $q->where(function ($sub) use ($user) {
                        $sub->whereIn('target_role', ['semua', 'guru'])
                            ->orWhere('user_id', $user->id);
                    });
                })
                ->orderByDesc('is_pinned')
                ->latest()
                ->paginate(10);
        }

        return view('pengumuman.index', compact('pengumumans', 'canManage', 'ready', 'role'));
    }

    /**
     * Store a new announcement (Admin & Guru only).
     */
    public function store(Request $request): RedirectResponse
    {
        if (! in_array(auth()->user()->role, ['admin', 'guru'])) {
            abort(403);
        }

        if (! FeatureSchema::hasTable('pengumumans')) {
            return back()->with('error', 'Tabel pengumuman belum dimigrasi. Jalankan php artisan migrate.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tipe' => 'required|in:info,penting,agenda',
            'target_role' => 'required|in:semua,guru,siswa',
        ]);

        Pengumuman::create([
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tipe' => $request->tipe,
            'target_role' => $request->target_role,
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        return back()->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    /**
     * Toggle pinned status on an announcement.
     */
    public function togglePin(Pengumuman $pengumuman): RedirectResponse
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && (int) $pengumuman->user_id !== (int) $user->id) {
            abort(403);
        }

        $pengumuman->update(['is_pinned' => ! $pengumuman->is_pinned]);

        return back()->with('success', $pengumuman->is_pinned ? 'Pengumuman disematkan.' : 'Semat pengumuman dilepas.');
    }

    /**
     * Delete an announcement.
     */
    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && (int) $pengumuman->user_id !== (int) $user->id) {
            abort(403);
        }

        $pengumuman->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
