<?php

namespace Database\Seeders;

use App\Ormawa;
use Illuminate\Database\Seeder;

class OrmawasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ormawas = ['Himasif', 'Himatif', 'Laos', 'HMIF'];

        foreach ($ormawas as $nama) {
            Ormawa::firstOrCreate(['nama_ormawa' => $nama]);
        }
    }
}
