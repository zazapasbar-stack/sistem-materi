<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\MateriDiskusi;
use App\Support\FeatureSchema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DiskusiController extends Controller
{
    /**
     * Post a question or reply in a material's discussion thread.
     */
    public function store(Request $request, Materi $materi): RedirectResponse
    {
        if (! FeatureSchema::hasTable('materi_diskusis')) {
            return back()->with('error', 'Tabel diskusi belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $request->validate([
            'komentar' => 'required|string|max:2000',
            'parent_id' => 'nullable|exists:materi_diskusis,id',
        ]);

        MateriDiskusi::create([
            'materi_id' => $materi->id,
            'user_id' => auth()->id(),
            'parent_id' => $request->parent_id,
            'komentar' => $request->komentar,
        ]);

        return back()->with('success', 'Komentar diskusi berhasil dikirim.');
    }

    /**
     * Delete a discussion message (owner, material author, or admin).
     */
    public function destroy(MateriDiskusi $diskusi): RedirectResponse
    {
        $user = auth()->user();
        $materiOwnerId = $diskusi->materi?->user_id;

        $allowed = $user->role === 'admin'
            || (int) $diskusi->user_id === (int) $user->id
            || ($user->role === 'guru' && (int) $materiOwnerId === (int) $user->id);

        if (! $allowed) {
            abort(403, 'Anda tidak memiliki izin menghapus komentar ini.');
        }

        $diskusi->delete();

        return back()->with('success', 'Komentar diskusi berhasil dihapus.');
    }
}
