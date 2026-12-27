<?php

namespace App;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $id_ormawa
 * @property string $nama_kategori
 * @property bool $is_open
 * @property Ormawa $ormawa
 * @property Tim[] $tims
 */
class Kategori extends Model
{
    use HasUuids;

    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['id_ormawa', 'nama_kategori', 'kategori', 'is_open'];

    protected $casts = [
        'is_open' => 'boolean',
    ];

    /**
     * Cek apakah kategori dimiliki ormawa tertentu.
     */
    public function isOrmawa(string ...$names): bool
    {
        return in_array($this->ormawa?->nama_ormawa, $names, true);
    }

    /**
     * Kategori yang tahap 2-nya memakai link video + link gdrive (PAP/Game).
     */
    public function isPapCategory(): bool
    {
        return in_array($this->kategori, ['pap', 'game', 'game-dev', 'gamedev'], true);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function ormawa()
    {
        return $this->belongsTo(Ormawa::class, 'id_ormawa');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tims()
    {
        return $this->hasMany(Tim::class, 'id_kategori');
    }
}
