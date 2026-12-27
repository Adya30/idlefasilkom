<?php

namespace App;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama_ormawa
 * @property Kategori[] $kategoris
 * @property User[] $users
 */
class Ormawa extends Model
{
    use HasUuids;

    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['nama_ormawa'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function kategoris()
    {
        return $this->hasMany(Kategori::class, 'id_ormawa');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->hasMany(User::class, 'id_ormawa');
    }
}
