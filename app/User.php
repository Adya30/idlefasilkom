<?php

namespace App;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'id_ormawa', 'profile_pict'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * User tanpa id_ormawa dianggap pengelola pusat (superadmin).
     */
    public function isSuperadmin(): bool
    {
        return empty($this->id_ormawa);
    }

    /**
     * Apakah user berhak mengelola kategori lomba ini?
     */
    public function ownsKategori(?Kategori $kategori): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        return $kategori !== null && (string) $kategori->id_ormawa === (string) $this->id_ormawa;
    }

    /**
     * Apakah user berhak mengelola tim ini (berdasarkan kategori tim)?
     */
    public function ownsTim(?Tim $tim): bool
    {
        return $tim !== null && $this->ownsKategori($tim->kategori);
    }
}
