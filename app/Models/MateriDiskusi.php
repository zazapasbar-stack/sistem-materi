<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriDiskusi extends Model
{
    protected $table = 'materi_diskusis';

    protected $fillable = [
        'materi_id',
        'user_id',
        'parent_id',
        'komentar',
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'parent_id')->with('user')->oldest();
    }
}
