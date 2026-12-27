<?php

namespace Database\Seeders;

use App\Kategori;
use App\Mahasiswa;
use App\Peserta;
use App\Tim;
use Illuminate\Database\Seeder;

class PesertasTableSeeder extends Seeder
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

                $tim = Tim::where('nama_tim', 'Tim ' . $kategori->nama_kategori . ' ' . $n)->first();

                if (!$tim) {
                    continue;
                }

                foreach ($anggota as $nim) {
                    Peserta::updateOrCreate(
                        ['nim' => $nim, 'id_tim' => $tim->id],
                        []
                    );
                }
            }
        }
    }
}
