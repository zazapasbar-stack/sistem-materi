<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    // Menampilkan data mata pelajaran
    public function index(Request $request)
    {
        $mataPelajaran = MataPelajaran::withCount('materi')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama_mapel', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.mata_pelajaran.index', compact('mataPelajaran'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('admin.mata_pelajaran.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        MataPelajaran::create([
            'nama_mapel' => $request->nama_mapel,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('admin.mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(MataPelajaran $mataPelajaran)
    {
       return view('admin.mata_pelajaran.edit', 
       compact('mataPelajaran'));
    }

    // Memperbarui data
    public function update(Request $request, MataPelajaran $mataPelajaran)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $mataPelajaran->update([
            'nama_mapel' => $request->nama_mapel,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('admin.mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    // Menghapus data
    public function destroy(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->delete();

        return redirect()
            ->route('admin.mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
