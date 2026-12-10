<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriLog extends Model
{
    protected $table = 'materi_logs';

    protected $fillable = [
        'materi_id',
        'user_id',
        'file_id',
        'action',
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function file()
    {
        return $this->belongsTo(FileMateri::class, 'file_id');
    }
}
