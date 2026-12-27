<?php

namespace Database\Seeders;

use App\Kategori;
use App\Mahasiswa;
use App\Tim;
use Illuminate\Database\Seeder;

class TimsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = Kategori::orderBy('kategori')->get()->values();
        $mahasiswas = Mahasiswa::orderBy('nim')->pluck('nim')->values();

        $indeksMahasiswa = 0;

        foreach ($kategoris as $kategori) {
            for ($n = 1; $n <= MahasiswasTableSeeder::TIM_PER_KATEGORI; $n++) {
                $anggota = $mahasiswas->slice($indeksMahasiswa, MahasiswasTableSeeder::ANGGOTA_PER_TIM)->values();
                $indeksMahasiswa += MahasiswasTableSeeder::ANGGOTA_PER_TIM;

                if ($anggota->isEmpty()) {
                    break;
                }

                Tim::updateOrCreate(
                    ['nama_tim' => 'Tim ' . $kategori->nama_kategori . ' ' . $n],
                    [
                        'id_kategori' => $kategori->id,
                        'ketua_tim' => $anggota->first(),
                        'submissionid' => md5('idle-seed-' . $kategori->kategori . '-' . $n),
                        'babak' => 1,
                        'starred' => false,
                    ]
                );
            }
        }
    }
}
