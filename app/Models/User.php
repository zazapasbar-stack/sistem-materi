<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function materi()
    {
        return $this->hasMany(Materi::class, 'user_id');
    }

    public function materiProgress()
    {
        return $this->hasMany(MateriProgress::class, 'user_id');
    }

    public function kuisHasils()
    {
        return $this->hasMany(KuisHasil::class, 'user_id');
    }

    public function pengumumans()
    {
        return $this->hasMany(Pengumuman::class, 'user_id');
    }
}