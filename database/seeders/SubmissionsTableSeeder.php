<?php

namespace Database\Seeders;

use App\Submission;
use App\Tim;
use Illuminate\Database\Seeder;

class SubmissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Tim::orderBy('nama_tim')->get() as $tim) {
            Submission::updateOrCreate(
                [
                    'id_tim' => $tim->id,
                    'judul' => 'Proposal ' . $tim->nama_tim,
                ],
                [
                    'file_path' => 'seed/' . $tim->submissionid . '.pdf',
                    'data' => null,
                    'token' => $tim->submissionid,
                ]
            );
        }
    }
}
