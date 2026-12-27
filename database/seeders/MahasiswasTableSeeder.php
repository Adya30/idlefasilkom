<?php

namespace Database\Seeders;

use App\Kategori;
use App\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswasTableSeeder extends Seeder
{
    /**
     * Jumlah tim per kategori dan anggota per tim (dipakai juga oleh seeder lain).
     */
    public const TIM_PER_KATEGORI = 2;
    public const ANGGOTA_PER_TIM = 3;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jumlahKategori = max(1, Kategori::count());
        $totalMahasiswa = $jumlahKategori * self::TIM_PER_KATEGORI * self::ANGGOTA_PER_TIM;

        for ($i = 1; $i <= $totalMahasiswa; $i++) {
            $nim = '22241010' . str_pad((string) $i, 4, '0', STR_PAD_LEFT);
            $urut = str_pad((string) $i, 2, '0', STR_PAD_LEFT);

            Mahasiswa::updateOrCreate(
                ['nim' => $nim],
                [
                    'nama' => 'Mahasiswa Demo ' . $urut,
                    'email' => 'mahasiswa' . str_pad((string) $i, 3, '0', STR_PAD_LEFT) . '@mail.unej.ac.id',
                    'no_hp' => '08120000' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                ]
            );
        }
    }
}
