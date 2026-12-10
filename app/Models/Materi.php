<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';

    protected $fillable = [
        'user_id',
        'mapel_id',
        'kategori_id',
        'judul',
        'deskripsi'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(
            MataPelajaran::class,
            'mapel_id'
        );
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function files()
    {
        return $this->hasMany(FileMateri::class, 'materi_id');
    }

    public function diskusi()
    {
        return $this->hasMany(MateriDiskusi::class, 'materi_id');
    }

    public function kuisSoals()
    {
        return $this->hasMany(KuisSoal::class, 'materi_id');
    }

    public function kuisHasils()
    {
        return $this->hasMany(KuisHasil::class, 'materi_id');
    }

    public function progress()
    {
        return $this->hasMany(MateriProgress::class, 'materi_id');
    }

    public function logs()
    {
        return $this->hasMany(MateriLog::class, 'materi_id');
    }
}