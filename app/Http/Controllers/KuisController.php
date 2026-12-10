<?php

namespace App\Http\Controllers;

use App\Models\KuisHasil;
use App\Models\KuisSoal;
use App\Models\Materi;
use App\Support\FeatureSchema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KuisController extends Controller
{
    /**
     * Manage quiz questions & view student scores for a material (Admin & owner Guru).
     */
    public function manage(Materi $materi): View
    {
        $this->authorizeOwnerOrAdmin($materi);

        $ready = FeatureSchema::hasTable('kuis_soals') && FeatureSchema::hasTable('kuis_hasils');
        $soals = $ready ? $materi->kuisSoals()->latest()->get() : collect();
        $hasils = $ready ? $materi->kuisHasils()->with('user')->latest()->take(20)->get() : collect();
        $isAdmin = auth()->user()->role === 'admin';

        return view('materi.kuis-manage', compact('materi', 'soals', 'hasils', 'ready', 'isAdmin'));
    }

    /**
     * Store a new quiz question for a material.
     */
    public function storeSoal(Request $request, Materi $materi): RedirectResponse
    {
        $this->authorizeOwnerOrAdmin($materi);

        if (! FeatureSchema::hasTable('kuis_soals')) {
            return back()->with('error', 'Tabel kuis belum dimigrasi.');
        }

        $request->validate([
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string|max:500',
            'opsi_b' => 'required|string|max:500',
            'opsi_c' => 'required|string|max:500',
            'opsi_d' => 'required|string|max:500',
            'jawaban_benar' => 'required|in:A,B,C,D',
            'pembahasan' => 'nullable|string',
        ]);

        KuisSoal::create([
            'materi_id' => $materi->id,
            'pertanyaan' => $request->pertanyaan,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'jawaban_benar' => $request->jawaban_benar,
            'pembahasan' => $request->pembahasan,
        ]);

        return back()->with('success', 'Soal latihan kuis berhasil ditambahkan.');
    }

    /**
     * Delete a quiz question.
     */
    public function destroySoal(KuisSoal $soal): RedirectResponse
    {
        $materi = $soal->materi;
        if (! $materi) {
            abort(404);
        }

        $this->authorizeOwnerOrAdmin($materi);
        $soal->delete();

        return back()->with('success', 'Soal kuis berhasil dihapus.');
    }

    /**
     * Evaluate a student's quiz submission and store their score.
     */
    public function submit(Request $request, Materi $materi): RedirectResponse
    {
        if (! FeatureSchema::hasTable('kuis_soals') || ! FeatureSchema::hasTable('kuis_hasils')) {
            return back()->with('error', 'Tabel kuis belum dimigrasi.');
        }

        $soals = $materi->kuisSoals()->get();
        if ($soals->isEmpty()) {
            return back()->with('error', 'Belum ada soal pada kuis materi ini.');
        }

        $answers = $request->input('jawaban', []);
        $correct = 0;
        $details = [];

        foreach ($soals as $soal) {
            $chosen = strtoupper((string) ($answers[$soal->id] ?? ''));
            $isCorrect = $chosen === strtoupper($soal->jawaban_benar);
            if ($isCorrect) {
                $correct++;
            }

            $details[$soal->id] = [
                'chosen' => $chosen,
                'correct' => strtoupper($soal->jawaban_benar),
                'is_correct' => $isCorrect,
            ];
        }

        $total = $soals->count();
        $score = (int) round(($correct / $total) * 100);

        KuisHasil::create([
            'materi_id' => $materi->id,
            'user_id' => auth()->id(),
            'total_soal' => $total,
            'jumlah_benar' => $correct,
            'skor' => $score,
            'detail_jawaban' => $details,
        ]);

        return back()
            ->with('success', "Kuis selesai! Skor Anda: {$score}/100 ({$correct} dari {$total} benar).")
            ->with('quiz_review', $details);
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

        abort(403, 'Anda tidak memiliki izin mengelola kuis materi ini.');
    }
}
