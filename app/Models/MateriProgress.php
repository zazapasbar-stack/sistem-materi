<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriProgress extends Model
{
    protected $table = 'materi_progress';

    protected $fillable = [
        'user_id',
        'materi_id',
        'is_completed',
        'is_bookmarked',
        'catatan_pribadi',
        'last_viewed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'is_bookmarked' => 'boolean',
        'last_viewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
}
