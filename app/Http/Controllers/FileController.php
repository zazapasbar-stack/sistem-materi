<?php

namespace App\Http\Controllers;

use App\Models\FileMateri;
use App\Models\MateriLog;
use App\Support\FeatureSchema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    /**
     * Stream a material file inline for browser preview.
     */
    public function preview(FileMateri $file): StreamedResponse
    {
        if (! Storage::disk('public')->exists($file->path_file)) {
            abort(404, 'File tidak ditemukan di penyimpanan.');
        }

        $mime = Storage::disk('public')->mimeType($file->path_file) ?: 'application/octet-stream';

        return Storage::disk('public')->response(
            $file->path_file,
            $file->nama_file,
            ['Content-Type' => $mime]
        );
    }

    /**
     * Download a material file with its original filename and record activity log.
     */
    public function download(FileMateri $file): StreamedResponse
    {
        if (! Storage::disk('public')->exists($file->path_file)) {
            abort(404, 'File tidak ditemukan di penyimpanan.');
        }

        if (auth()->check() && FeatureSchema::hasTable('materi_logs')) {
            MateriLog::create([
                'materi_id' => $file->materi_id,
                'user_id' => auth()->id(),
                'file_id' => $file->id,
                'action' => 'download',
            ]);
        }

        return Storage::disk('public')->download($file->path_file, $file->nama_file);
    }
}
