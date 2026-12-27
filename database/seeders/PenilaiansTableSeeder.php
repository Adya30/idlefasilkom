<?php

namespace Database\Seeders;

use App\Penilaian;
use App\Tim;
use Illuminate\Database\Seeder;

class PenilaiansTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Tim::orderBy('nama_tim')->get()->values() as $index => $tim) {
            Penilaian::updateOrCreate(
                ['id_tim' => $tim->id, 'babak' => 1],
                ['nilai' => 78 + ($index % 15)]
            );
        }
    }
}
