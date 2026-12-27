<?php

namespace Database\Seeders;

use App\Kategori;
use App\Ormawa;
use Illuminate\Database\Seeder;

class KategorisTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            'Himasif' => [
                ['PPL', 'ppl'],
                ['Smart City', 'smart-city'],
                ['Bisnis TIK', 'bisnis-tik'],
            ],

            'Himatif' => [
                ['UI/UX', 'uiux'],
                ['Game Development', 'game-dev'],
                ['Animasi', 'animasi'],
                ['IOT', 'iot'],
            ],

            'HMIF' => [
                ['CPC', 'cpc'],
                ['KTI', 'kti'],
            ],

            'Laos' => [
                ['CTF', 'ctf'],
            ],
        ];

        foreach ($kategoris as $namaOrmawa => $daftar) {
            $ormawa = Ormawa::where('nama_ormawa', $namaOrmawa)->first();

            if (!$ormawa) {
                continue;
            }

            foreach ($daftar as [$nama, $slug]) {
                Kategori::updateOrCreate(
                    ['kategori' => $slug],
                    [
                        'id_ormawa' => $ormawa->id,
                        'nama_kategori' => $nama,
                        'is_open' => true,
                    ]
                );
            }
        }
    }
}
