<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FileMateri extends Model
{
    protected $table = 'files';

    protected $fillable = [
        'materi_id',
        'nama_file',
        'path_file',
        'tipe_file',
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    /**
     * Get lowercase file extension.
     */
    public function getExtensionAttribute(): string
    {
        $ext = pathinfo($this->nama_file, PATHINFO_EXTENSION);

        return strtolower($ext ?: ($this->tipe_file ?? 'file'));
    }

    /**
     * Categorize file type for badge styling and preview handling.
     */
    public function getFileCategoryAttribute(): string
    {
        $ext = $this->extension;

        if ($ext === 'pdf') {
            return 'pdf';
        }
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
            return 'image';
        }
        if (in_array($ext, ['mp4', 'webm', 'ogg', 'mov'])) {
            return 'video';
        }
        if (in_array($ext, ['mp3', 'wav', 'aac', 'm4a'])) {
            return 'audio';
        }
        if (in_array($ext, ['doc', 'docx', 'odt', 'txt', 'rtf'])) {
            return 'document';
        }
        if (in_array($ext, ['ppt', 'pptx', 'odp'])) {
            return 'presentation';
        }
        if (in_array($ext, ['xls', 'xlsx', 'csv', 'ods'])) {
            return 'spreadsheet';
        }
        if (in_array($ext, ['zip', 'rar', '7z'])) {
            return 'archive';
        }

        return 'other';
    }

    /**
     * Whether the file can be previewed inline inside the browser.
     */
    public function isPreviewable(): bool
    {
        return in_array($this->file_category, ['pdf', 'image', 'video', 'audio']);
    }

    /**
     * Get human-readable file size from public storage disk.
     */
    public function getFormattedSizeAttribute(): string
    {
        if (! $this->path_file || ! Storage::disk('public')->exists($this->path_file)) {
            return '-';
        }

        $bytes = Storage::disk('public')->size($this->path_file);
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1) . ' KB';
        }

        return round($bytes / 1048576, 2) . ' MB';
    }
}
