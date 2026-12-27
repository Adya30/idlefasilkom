<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            OrmawasTableSeeder::class,
            KategorisTableSeeder::class,
            UsersTableSeeder::class,
            MahasiswasTableSeeder::class,
            TimsTableSeeder::class,
            PesertasTableSeeder::class,
            SubmissionsTableSeeder::class,
            PenilaiansTableSeeder::class,
            PostsTableSeeder::class,
            PostImagesTableSeeder::class,
        ]);
    }
}
