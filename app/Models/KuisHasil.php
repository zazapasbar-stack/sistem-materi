<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuisHasil extends Model
{
    protected $table = 'kuis_hasils';

    protected $fillable = [
        'materi_id',
        'user_id',
        'total_soal',
        'jumlah_benar',
        'skor',
        'detail_jawaban',
    ];

    protected $casts = [
        'detail_jawaban' => 'array',
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
