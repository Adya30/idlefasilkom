<?php

namespace App;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $id_kategori
 * @property string $ketua_tim
 * @property string $nama_tim
 * @property string $submissionid
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 * @property Kategori $kategori
 * @property Mahasiswa $mahasiswa
 * @property Peserta[] $pesertas
 * @property Submission[] $submissions
 */
class Tim extends Model
{
    use HasUuids, SoftDeletes;
    /**
     * @var array
     */
    protected $fillable = ['id_kategori', 'ketua_tim', 'nama_tim', 'submissionid', 'babak', 'starred','created_at', 'updated_at', 'deleted_at'];

    /**
     * Token submit acak 40 karakter, tidak dapat ditebak dari nama/tanggal.
     */
    public static function generateSubmissionToken(): string
    {
        do {
            $token = Str::random(40);
        } while (Tim::withTrashed()->where('submissionid', $token)->exists());

        return $token;
    }

    public static function createTim($id_kategori, $ketua_tim, $nama_tim)
    {
        $tim = Tim::create([
            'id_kategori' => $id_kategori,
            'nama_tim' => $nama_tim,
            'ketua_tim' => $ketua_tim->nim,
            'submissionid' => self::generateSubmissionToken(),
            'babak' => 1
        ]);

        return $tim;
    }

    public static function updateKompetisi($id, $babak)
    {
        if (Tim::findOrFail($id)->update([
            'babak' => $babak,
            'submissionid' => self::generateSubmissionToken()
        ])) {
            return true;
        }

        return false;
    }

    public static function updateTim($id, $nama_tim, $ketua)
    {
        $tim = Tim::findOrFail($id);
        if($tim->update([
            'nama_tim' => $nama_tim,
            'ketua_tim' => $ketua
        ])){
            return true;
        }
        return false;
    }

    public static function deleteTim($id)
    {
        $tim = Tim::with('pesertas')->findOrFail($id);
        foreach ($tim->pesertas as $peserta) {
            Peserta::findOrFail($peserta->id)->delete();
        }
        $tim->delete();
        return true;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'ketua_tim', 'nim');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pesertas()
    {
        return $this->hasMany(Peserta::class, 'id_tim');
    }

    public function nilais()
    {
        return $this->hasMany(Penilaian::class, 'id_tim');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class, 'id_tim');
    }
}
