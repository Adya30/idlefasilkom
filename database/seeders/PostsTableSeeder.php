<?php

namespace Database\Seeders;

use App\Post;
use App\User;
use Illuminate\Database\Seeder;

class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'himasif@ilkom.com')->first();

        if (!$admin) {
            return;
        }

        $posts = [
            [
                'title' => 'Pembukaan Pendaftaran IDLe 2026',
                'kategori' => 'Umum',
                'tumbnail' => '/assets/img/kategori/ppl.jpg',
                'description' => '<p>Pendaftaran IDLe 2026 resmi dibuka. Ajak tim terbaikmu untuk mengikuti cabang lomba yang tersedia dan tunjukkan inovasi terbaikmu.</p>',
            ],
            [
                'title' => 'Panduan Pendaftaran Tim dan Anggota',
                'kategori' => 'Umum',
                'tumbnail' => '/assets/img/kategori/smart-city.jpg',
                'description' => '<p>Setiap tim terdiri dari 2 hingga 3 mahasiswa aktif Universitas Jember. Pastikan data ketua dan anggota diisi dengan benar saat mendaftar.</p>',
            ],
            [
                'title' => 'Update Bidang Lomba Game Development',
                'kategori' => 'game-dev',
                'tumbnail' => '/assets/img/kategori/game-dev.jpg',
                'description' => '<p>Simak jadwal dan ketentuan terbaru bidang lomba Game Development. Siapkan karya terbaikmu sebelum batas pengumpulan.</p>',
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['title' => $post['title']],
                [
                    'kategori' => $post['kategori'],
                    'tumbnail' => $post['tumbnail'],
                    'description' => $post['description'],
                    'id_user' => $admin->id,
                ]
            );
        }
    }
}
